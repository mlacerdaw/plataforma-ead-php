<?php
/**
 * Sistema Automático de Migrações
 * Executa todas as migrações pendentes automaticamente
 */

require_once __DIR__ . '/../config/database.php';

class MigrationManager {
    private $conn;
    private $migrations_dir;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
        $this->migrations_dir = __DIR__;
        $this->createMigrationsTable();
    }
    
    /**
     * Cria tabela de controle de migrações
     */
    private function createMigrationsTable() {
        $query = "CREATE TABLE IF NOT EXISTS migrations (
            id INT AUTO_INCREMENT PRIMARY KEY,
            migration_name VARCHAR(255) NOT NULL UNIQUE,
            executed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            status ENUM('success', 'failed') DEFAULT 'success',
            error_message TEXT NULL
        )";
        
        try {
            $this->conn->exec($query);
        } catch (PDOException $e) {
            die("Erro ao criar tabela de migrações: " . $e->getMessage());
        }
    }
    
    /**
     * Lista todas as migrações disponíveis
     */
    private function getAvailableMigrations() {
        $migrations = [];
        $files = glob($this->migrations_dir . '/*.sql');
        
        foreach ($files as $file) {
            $filename = basename($file);
            if ($filename !== 'migrate.php') {
                $migrations[] = $filename;
            }
        }
        
        sort($migrations);
        return $migrations;
    }
    
    /**
     * Lista migrações já executadas
     */
    private function getExecutedMigrations() {
        $query = "SELECT migration_name FROM migrations WHERE status = 'success'";
        $stmt = $this->conn->query($query);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
    
    /**
     * Executa uma migração específica
     */
    private function executeMigration($filename) {
        $filepath = $this->migrations_dir . '/' . $filename;
        
        if (!file_exists($filepath)) {
            throw new Exception("Arquivo de migração não encontrado: $filename");
        }
        
        $sql = file_get_contents($filepath);
        if ($sql === false) {
            throw new Exception("Erro ao ler arquivo de migração: $filename");
        }
        
        // Dividir o SQL em comandos individuais
        $commands = array_filter(array_map('trim', explode(';', $sql)));
        
        $this->conn->beginTransaction();
        
        try {
            foreach ($commands as $command) {
                if (!empty($command) && !preg_match('/^--/', $command)) {
                    $this->conn->exec($command);
                }
            }
            
            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            throw $e;
        }
    }
    
    /**
     * Registra migração como executada
     */
    private function recordMigration($filename, $status = 'success', $error = null) {
        $query = "INSERT INTO migrations (migration_name, status, error_message) 
                  VALUES (:filename, :status, :error)
                  ON DUPLICATE KEY UPDATE 
                  status = :status, 
                  error_message = :error,
                  executed_at = CURRENT_TIMESTAMP";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            'filename' => $filename,
            'status' => $status,
            'error' => $error
        ]);
    }
    
    /**
     * Executa todas as migrações pendentes
     */
    public function runMigrations() {
        echo "🚀 Iniciando execução automática de migrações...\n\n";
        
        $available = $this->getAvailableMigrations();
        $executed = $this->getExecutedMigrations();
        $pending = array_diff($available, $executed);
        
        if (empty($pending)) {
            echo "✅ Todas as migrações já foram executadas!\n";
            return;
        }
        
        echo "📋 Migrações pendentes: " . count($pending) . "\n";
        foreach ($pending as $migration) {
            echo "   - $migration\n";
        }
        echo "\n";
        
        $success_count = 0;
        $error_count = 0;
        
        foreach ($pending as $migration) {
            echo "🔄 Executando: $migration... ";
            
            try {
                $this->executeMigration($migration);
                $this->recordMigration($migration, 'success');
                echo "✅ Sucesso!\n";
                $success_count++;
            } catch (Exception $e) {
                $this->recordMigration($migration, 'failed', $e->getMessage());
                echo "❌ Erro: " . $e->getMessage() . "\n";
                $error_count++;
            }
        }
        
        echo "\n📊 Resumo da execução:\n";
        echo "   ✅ Sucessos: $success_count\n";
        echo "   ❌ Erros: $error_count\n";
        
        if ($error_count > 0) {
            echo "\n⚠️  Algumas migrações falharam. Verifique os logs.\n";
        } else {
            echo "\n🎉 Todas as migrações foram executadas com sucesso!\n";
        }
    }
    
    /**
     * Mostra status das migrações
     */
    public function showStatus() {
        echo "📊 Status das Migrações:\n\n";
        
        $available = $this->getAvailableMigrations();
        $executed = $this->getExecutedMigrations();
        
        echo "📁 Migrações disponíveis: " . count($available) . "\n";
        echo "✅ Migrações executadas: " . count($executed) . "\n";
        echo "⏳ Migrações pendentes: " . (count($available) - count($executed)) . "\n\n";
        
        if (!empty($available)) {
            echo "📋 Lista detalhada:\n";
            foreach ($available as $migration) {
                $status = in_array($migration, $executed) ? "✅" : "⏳";
                echo "   $status $migration\n";
            }
        }
    }
    
    /**
     * Reverte uma migração específica (se possível)
     */
    public function rollbackMigration($filename) {
        echo "🔄 Revertendo migração: $filename...\n";
        
        // Verificar se a migração foi executada
        $query = "SELECT * FROM migrations WHERE migration_name = :filename";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['filename' => $filename]);
        $migration = $stmt->fetch();
        
        if (!$migration) {
            echo "❌ Migração não encontrada: $filename\n";
            return;
        }
        
        if ($migration['status'] !== 'success') {
            echo "❌ Migração não foi executada com sucesso: $filename\n";
            return;
        }
        
        // Remover registro da migração
        $query = "DELETE FROM migrations WHERE migration_name = :filename";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['filename' => $filename]);
        
        echo "✅ Migração revertida: $filename\n";
        echo "⚠️  ATENÇÃO: Dados criados pela migração não foram removidos automaticamente!\n";
    }
}

// Executar migrações se chamado diretamente
if (basename($_SERVER['PHP_SELF']) === 'migrate.php') {
    try {
        $migrationManager = new MigrationManager();
        
        // Verificar argumentos da linha de comando
        $action = $argv[1] ?? 'run';
        
        switch ($action) {
            case 'run':
                $migrationManager->runMigrations();
                break;
            case 'status':
                $migrationManager->showStatus();
                break;
            case 'rollback':
                $filename = $argv[2] ?? null;
                if ($filename) {
                    $migrationManager->rollbackMigration($filename);
                } else {
                    echo "❌ Especifique o nome do arquivo de migração para reverter.\n";
                    echo "Uso: php migrate.php rollback nome_arquivo.sql\n";
                }
                break;
            default:
                echo "Uso: php migrate.php [run|status|rollback]\n";
                echo "  run      - Executa todas as migrações pendentes\n";
                echo "  status   - Mostra status das migrações\n";
                echo "  rollback - Reverte uma migração específica\n";
        }
        
    } catch (Exception $e) {
        echo "❌ Erro fatal: " . $e->getMessage() . "\n";
        exit(1);
    }
}
?>
