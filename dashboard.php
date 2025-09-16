<?php
// Arquivo atualizado automaticamente para o sistema de layout centralizado
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    require_once 'config/database.php';
    require_once 'config/session.php';
    require_once 'classes/User.php';
    require_once 'classes/Course.php';
    require_once 'classes/Classroom.php';
    require_once 'includes/layout.php';

    // Verificar se está logado
    requireLogin();

    $database = new Database();
    $db = $database->getConnection();

    // Se for admin, mostrar painel administrativo
    if (isAdmin()) {
        include 'admin/dashboard.php';
    } else {
        include 'student/dashboard.php';
    }
} catch (Exception $e) {
    echo "Erro: " . $e->getMessage();
    echo "<br>Arquivo: " . $e->getFile();
    echo "<br>Linha: " . $e->getLine();
}
?>