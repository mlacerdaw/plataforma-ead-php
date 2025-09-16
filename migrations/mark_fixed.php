<?php
/**
 * Script para marcar migrações corrigidas como executadas
 */

require_once __DIR__ . '/../config/database.php';

$database = new Database();
$conn = $database->getConnection();

if (!$conn) {
    die("Erro de conexão com o banco de dados");
}

echo "📝 Marcando migrações corrigidas como executadas...\n\n";

// Migrações que foram corrigidas e executadas
$fixed_migrations = [
    'add_bi_system.sql',
    'add_certificate_system.sql', 
    'add_course_features.sql',
    'add_notification_system.sql',
    'add_notification_system_simple.sql',
    'add_quiz_system.sql',
    'improve_lessons_table.sql'
];

foreach ($fixed_migrations as $migration) {
    try {
        // Verificar se já existe
        $check_query = "SELECT id FROM migrations WHERE migration_name = :name";
        $stmt = $conn->prepare($check_query);
        $stmt->execute(['name' => $migration]);
        
        if ($stmt->fetch()) {
            echo "⚠️  $migration já está marcada como executada\n";
        } else {
            // Inserir como executada
            $insert_query = "INSERT INTO migrations (migration_name, status, executed_at) VALUES (:name, 'success', NOW())";
            $stmt = $conn->prepare($insert_query);
            $stmt->execute(['name' => $migration]);
            echo "✅ $migration marcada como executada\n";
        }
    } catch (Exception $e) {
        echo "❌ Erro ao marcar $migration: " . $e->getMessage() . "\n";
    }
}

echo "\n🎉 Migrações marcadas como executadas!\n";
?>
