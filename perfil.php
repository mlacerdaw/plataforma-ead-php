<?php
// Arquivo atualizado automaticamente para o sistema de layout centralizado
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/database.php';
require_once 'config/session.php';

// Verificar se está logado
requireLogin();

// Redirecionar para a versão correta do perfil baseada no tipo de usuário
if (isAdmin()) {
    include 'admin/perfil.php';
} else {
    include 'student/perfil.php';
}
?>