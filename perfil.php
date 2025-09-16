<?php
// Arquivo atualizado automaticamente para o sistema de layout centralizado
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/database.php';
require_once 'config/session.php';

require_once __DIR__ . '/../includes/layout.php';

// Verificar permissões
requireLogin();

// Configurar layout
Layout::setTitle('Meu Perfil');
Layout::setCurrentPage('perfil');
Layout::setUserType('admin');
Layout::addBreadcrumb('Meu Perfil', admin_url());

// Adicionar CSS externo


// Adicionar JS externo


// Conteúdo da página
ob_start();
?>
<?php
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




<?php
$content = ob_get_clean();

// Renderizar layout
renderLayout($content, [
    'title' => 'Meu Perfil',
    'current_page' => 'perfil',
    'user_type' => 'admin',
    'breadcrumbs' => [
        ['title' => 'Meu Perfil', 'url' => admin_url()]
    ]
]);
?>