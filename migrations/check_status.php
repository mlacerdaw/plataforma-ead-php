<?php
/**
 * Script para verificar status das migrações
 */

require_once __DIR__ . '/../config/database.php';

$database = new Database();
$conn = $database->getConnection();

if (!$conn) {
    die("Erro de conexão com o banco de dados");
}

echo "📊 Status das Migrações:\n\n";

// Verificar migrações executadas
$query = "SELECT migration_name, status, executed_at FROM migrations ORDER BY executed_at DESC";
$stmt = $conn->query($query);
$executed = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "✅ Migrações executadas: " . count($executed) . "\n";
foreach ($executed as $migration) {
    $status_icon = $migration['status'] === 'success' ? '✅' : '❌';
    echo "   $status_icon {$migration['migration_name']} - {$migration['executed_at']}\n";
}

// Verificar arquivos de migração disponíveis
$files = glob(__DIR__ . '/*.sql');
$available = [];
foreach ($files as $file) {
    $filename = basename($file);
    if ($filename !== 'migrate.php') {
        $available[] = $filename;
    }
}

echo "\n📁 Arquivos de migração disponíveis: " . count($available) . "\n";
foreach ($available as $file) {
    $executed_names = array_column($executed, 'migration_name');
    $status_icon = in_array($file, $executed_names) ? '✅' : '⏳';
    echo "   $status_icon $file\n";
}

echo "\n🎯 Resumo:\n";
echo "   - Total de arquivos: " . count($available) . "\n";
echo "   - Executadas com sucesso: " . count(array_filter($executed, fn($m) => $m['status'] === 'success')) . "\n";
echo "   - Pendentes: " . (count($available) - count(array_filter($executed, fn($m) => $m['status'] === 'success'))) . "\n";
?>
