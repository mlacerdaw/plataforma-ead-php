<?php
/**
 * Script para executar migrações essenciais
 */

require_once __DIR__ . '/../config/database.php';

$database = new Database();
$conn = $database->getConnection();

if (!$conn) {
    die("Erro de conexão com o banco de dados");
}

echo "🚀 Executando migrações essenciais...\n\n";

// Lista de migrações essenciais (em ordem)
$essential_migrations = [
    'add_notification_system_simple.sql',
    'add_quiz_system.sql',
    'add_certificate_system.sql'
];

foreach ($essential_migrations as $migration) {
    $filepath = __DIR__ . '/' . $migration;
    
    if (!file_exists($filepath)) {
        echo "❌ Arquivo não encontrado: $migration\n";
        continue;
    }
    
    echo "🔄 Executando: $migration... ";
    
    try {
        $sql = file_get_contents($filepath);
        $commands = array_filter(array_map('trim', explode(';', $sql)));
        
        $transaction_started = false;
        
        foreach ($commands as $command) {
            if (!empty($command) && !preg_match('/^--/', $command)) {
                if (!$transaction_started) {
                    $conn->beginTransaction();
                    $transaction_started = true;
                }
                $conn->exec($command);
            }
        }
        
        if ($transaction_started) {
            $conn->commit();
        }
        echo "✅ Sucesso!\n";
        
    } catch (Exception $e) {
        if ($transaction_started) {
            try {
                $conn->rollBack();
            } catch (Exception $rollback_e) {
                // Ignorar erro de rollback
            }
        }
        echo "❌ Erro: " . $e->getMessage() . "\n";
    }
}

echo "\n🎉 Migrações essenciais concluídas!\n";
?>
