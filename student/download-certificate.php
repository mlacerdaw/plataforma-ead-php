<?php
// Arquivo atualizado automaticamente para o sistema de layout centralizado
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../classes/Certificate.php';

require_once __DIR__ . '/../includes/layout.php';

// Verificar permissões
requireLogin();

// Configurar layout
Layout::setTitle('Download de Certificado');
Layout::setCurrentPage('certificados');
Layout::setUserType('student');
Layout::addBreadcrumb('Download de Certificado', student_url());

// Adicionar CSS externo


// Adicionar JS externo


// Conteúdo da página
ob_start();
?>
<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../classes/Certificate.php';

// Verificar se está logado
requireLogin();

$database = new Database();
$db = $database->getConnection();
$certificate = new Certificate($db);

$certificate_id = $_GET['id'] ?? null;

if (!$certificate_id) {
    header('Location: certificados.php');
    exit;
}

// Verificar se o certificado pertence ao usuário
$certificate->id = $certificate_id;
if ($certificate->readOne()) {
    if ($certificate->aluno_id != $_SESSION['user_id']) {
        header('Location: certificados.php');
        exit;
    }
    
    // Fazer download do certificado
    if (!$certificate->download($certificate_id)) {
        header('Location: certificados.php?error=download_failed');
        exit;
    }
} else {
    header('Location: certificados.php?error=certificate_not_found');
    exit;
}
?>




<?php
$content = ob_get_clean();

// Renderizar layout
renderLayout($content, [
    'title' => 'Download de Certificado',
    'current_page' => 'certificados',
    'user_type' => 'student',
    'breadcrumbs' => [
        ['title' => 'Download de Certificado', 'url' => student_url()]
    ]
]);
?>