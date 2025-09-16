<?php
// Arquivo atualizado automaticamente para o sistema de layout centralizado
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../config/database.php';
require_once '../classes/Lesson.php';

require_once __DIR__ . '/../includes/layout.php';

// Verificar permissões
// Sem verificação de permissão específica

// Configurar layout
Layout::setTitle('Salvar Progresso');
Layout::setCurrentPage('progresso');
Layout::setUserType('student');
Layout::addBreadcrumb('Salvar Progresso', student_url());

// Adicionar CSS externo


// Adicionar JS externo


// Conteúdo da página
ob_start();
?>
<?php
session_start();
require_once '../config/database.php';
require_once '../classes/Lesson.php';

// Verificar se está logado
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Não autorizado']);
    exit();
}

// Verificar se é POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Método não permitido']);
    exit();
}

// Obter dados do JSON
$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['aula_id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Dados inválidos']);
    exit();
}

$database = new Database();
$db = $database->getConnection();
$lesson = new Lesson($db);

// Preparar dados do progresso
$progresso_data = [
    'status' => $input['status'] ?? 'em_andamento',
    'progresso_percentual' => $input['progresso_percentual'] ?? 0,
    'tempo_assistido' => $input['tempo_assistido'] ?? 0,
    'data_inicio' => date('Y-m-d H:i:s'),
    'data_conclusao' => ($input['status'] === 'concluida') ? date('Y-m-d H:i:s') : null
];

// Salvar progresso
if ($lesson->updateProgress($_SESSION['user_id'], $input['aula_id'], $progresso_data)) {
    echo json_encode(['success' => true, 'message' => 'Progresso salvo com sucesso']);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Erro ao salvar progresso']);
}
?>




<?php
$content = ob_get_clean();

// Renderizar layout
renderLayout($content, [
    'title' => 'Salvar Progresso',
    'current_page' => 'progresso',
    'user_type' => 'student',
    'breadcrumbs' => [
        ['title' => 'Salvar Progresso', 'url' => student_url()]
    ]
]);
?>