<?php
/**
 * Script para executar migração de certificados
 */

require_once __DIR__ . '/../config/database.php';

$database = new Database();
$conn = $database->getConnection();

if (!$conn) {
    die("Erro de conexão com o banco de dados");
}

// Executar migração de certificados
$sql_file = __DIR__ . '/add_certificate_system.sql';

if (!file_exists($sql_file)) {
    die("Arquivo não encontrado: add_certificate_system.sql");
}

echo "🔄 Executando migração de certificados...\n";

$sql = file_get_contents($sql_file);
$commands = array_filter(array_map('trim', explode(';', $sql)));

$success_count = 0;
$error_count = 0;

foreach ($commands as $command) {
    if (!empty($command) && !preg_match('/^--/', $command)) {
        try {
            $conn->exec($command);
            $success_count++;
        } catch (Exception $e) {
            echo "❌ Erro: " . $e->getMessage() . "\n";
            $error_count++;
        }
    }
}

echo "✅ Comandos executados com sucesso: $success_count\n";
echo "❌ Comandos com erro: $error_count\n";

if ($error_count == 0) {
    echo "🎉 Migração de certificados executada com sucesso!\n";
} else {
    echo "⚠️  Alguns comandos falharam, mas a migração pode ter sido parcialmente executada.\n";
}
?>
