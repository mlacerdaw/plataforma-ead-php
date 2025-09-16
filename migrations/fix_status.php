<?php
/**
 * Script para corrigir status das migrações
 */

require_once __DIR__ . '/../config/database.php';

$database = new Database();
$conn = $database->getConnection();

if (!$conn) {
    die("Erro de conexão com o banco de dados");
}

echo "🔧 Corrigindo status das migrações...\n\n";

// Migrações que foram executadas com sucesso
$successful_migrations = [
    'add_bi_system.sql',
    'add_certificate_system.sql', 
    'add_course_features.sql',
    'add_notification_system.sql',
    'add_notification_system_simple.sql',
    'add_quiz_system.sql',
    'improve_lessons_table.sql'
];

foreach ($successful_migrations as $migration) {
    try {
        // Atualizar status para success
        $update_query = "UPDATE migrations SET status = 'success' WHERE migration_name = :name";
        $stmt = $conn->prepare($update_query);
        $stmt->execute(['name' => $migration]);
        
        if ($stmt->rowCount() > 0) {
            echo "✅ $migration atualizada para sucesso\n";
        } else {
            echo "⚠️  $migration não encontrada na tabela\n";
        }
    } catch (Exception $e) {
        echo "❌ Erro ao atualizar $migration: " . $e->getMessage() . "\n";
    }
}

echo "\n🎉 Status das migrações corrigido!\n";
?>
