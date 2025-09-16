<?php
// Arquivo atualizado automaticamente para o sistema de layout centralizado
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../classes/Course.php';

require_once __DIR__ . '/../includes/layout.php';

// Verificar permissões
requireLogin();

// Configurar layout
Layout::setTitle('Curso');
Layout::setCurrentPage('curso');
Layout::setUserType('student');
Layout::addBreadcrumb('Curso', student_url());

// Adicionar CSS externo


// Adicionar JS externo


// Conteúdo da página
ob_start();
?>
<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../classes/Course.php';

// Verificar se está logado
requireLogin();

// Verificar se foi fornecido um ID de curso
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: meus-cursos.php');
    exit();
}

$database = new Database();
$db = $database->getConnection();
$course = new Course($db);

// Buscar dados do curso
$course->id = $_GET['id'];
if (!$course->readOne()) {
    header('Location: meus-cursos.php');
    exit();
}

// Simular aulas do curso (em um sistema real, isso viria do banco)
$aulas = [
    [
        'id' => 1,
        'titulo' => 'Introdução ao ' . $course->titulo,
        'descricao' => 'Aula introdutória sobre os conceitos básicos',
        'duracao' => '15 min',
        'concluida' => true,
        'video_url' => '#'
    ],
    [
        'id' => 2,
        'titulo' => 'Configuração do Ambiente',
        'descricao' => 'Como configurar o ambiente de desenvolvimento',
        'duracao' => '25 min',
        'concluida' => true,
        'video_url' => '#'
    ],
    [
        'id' => 3,
        'titulo' => 'Primeiros Passos',
        'descricao' => 'Começando a programar',
        'duracao' => '30 min',
        'concluida' => false,
        'video_url' => '#'
    ],
    [
        'id' => 4,
        'titulo' => 'Conceitos Avançados',
        'descricao' => 'Aprofundando os conhecimentos',
        'duracao' => '45 min',
        'concluida' => false,
        'video_url' => '#'
    ],
    [
        'id' => 5,
        'titulo' => 'Projeto Prático',
        'descricao' => 'Aplicando tudo que foi aprendido',
        'duracao' => '60 min',
        'concluida' => false,
        'video_url' => '#'
    ]
];

// Calcular progresso
$aulas_concluidas = array_filter($aulas, function($aula) {
    return $aula['concluida'];
});
$progresso = count($aulas_concluidas) / count($aulas) * 100;
?>

<?php
$page_title = 'Curso - Plataforma EAD';
$current_page = 'curso';
include '../templates/header.php';
?>

    <div class="container-fluid">
        <div class="row">
            <?php include '../templates/student_sidebar.php'; ?>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
                <div class="main-content p-4">
                    <!-- Header -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h2><?php echo htmlspecialchars($course->titulo); ?></h2>
                            <p class="text-muted mb-0"><?php echo htmlspecialchars($course->descricao); ?></p>
                        </div>
                        <div>
                            <a href="meus-cursos.php" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Voltar aos Cursos
                            </a>
                        </div>
                    </div>

                    <!-- Progress Section -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="lesson-card">
                                <div class="card-body p-4">
                                    <div class="row align-items-center">
                                        <div class="col-md-8">
                                            <h5 class="mb-2">Progresso do Curso</h5>
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="text-muted"><?php echo count($aulas_concluidas); ?> de <?php echo count($aulas); ?> aulas concluídas</span>
                                                <span class="fw-bold"><?php echo round($progresso); ?>%</span>
                                            </div>
                                            <div class="progress" style="height: 10px;">
                                                <div class="progress-bar bg-primary" role="progressbar" 
                                                     style="width: <?php echo $progresso; ?>%">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4 text-center">
                                            <div class="position-relative d-inline-block">
                                                <svg width="80" height="80" class="progress-ring">
                                                    <circle cx="40" cy="40" r="30" fill="none" stroke="#e9ecef" stroke-width="6"/>
                                                    <circle cx="40" cy="40" r="30" fill="none" stroke="#007bff" stroke-width="6" 
                                                            stroke-dasharray="<?php echo 2 * 3.14159 * 30; ?>" 
                                                            stroke-dashoffset="<?php echo 2 * 3.14159 * 30 * (1 - $progresso / 100); ?>"
                                                            stroke-linecap="round" transform="rotate(-90 40 40)"/>
                                                </svg>
                                                <div class="position-absolute top-50 start-50 translate-middle">
                                                    <h4 class="mb-0"><?php echo round($progresso); ?>%</h4>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Lessons List -->
                    <div class="row">
                        <div class="col-12">
                            <h4 class="mb-3">Aulas do Curso</h4>
                            <?php foreach ($aulas as $index => $aula): ?>
                            <div class="lesson-card <?php echo $aula['concluida'] ? 'completed' : ($index === 2 ? 'current' : ''); ?>">
                                <div class="card-body p-4">
                                    <div class="row align-items-center">
                                        <div class="col-md-8">
                                            <div class="d-flex align-items-center mb-2">
                                                <i class="fas fa-<?php echo $aula['concluida'] ? 'check-circle text-success' : ($index === 2 ? 'play-circle text-primary' : 'circle text-muted'); ?> me-3 fs-4"></i>
                                                <div>
                                                    <h5 class="mb-1"><?php echo htmlspecialchars($aula['titulo']); ?></h5>
                                                    <p class="text-muted mb-0"><?php echo htmlspecialchars($aula['descricao']); ?></p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4 text-end">
                                            <div class="d-flex align-items-center justify-content-end">
                                                <span class="badge bg-<?php echo $aula['concluida'] ? 'success' : ($index === 2 ? 'primary' : 'secondary'); ?> me-2">
                                                    <?php echo $aula['concluida'] ? 'Concluída' : ($index === 2 ? 'Atual' : 'Pendente'); ?>
                                                </span>
                                                <small class="text-muted me-3">
                                                    <i class="fas fa-clock me-1"></i><?php echo $aula['duracao']; ?>
                                                </small>
                                                <?php if ($aula['concluida']): ?>
                                                    <button class="btn btn-success btn-sm" disabled>
                                                        <i class="fas fa-check me-1"></i>Concluída
                                                    </button>
                                                <?php elseif ($index === 2): ?>
                                                    <a href="<?php echo $aula['video_url']; ?>" class="btn btn-primary btn-sm">
                                                        <i class="fas fa-play me-1"></i>Assistir
                                                    </a>
                                                <?php else: ?>
                                                    <button class="btn btn-outline-secondary btn-sm" disabled>
                                                        <i class="fas fa-lock me-1"></i>Bloqueada
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
<?php include '../templates/footer.php'; ?>




<?php
$content = ob_get_clean();

// Renderizar layout
renderLayout($content, [
    'title' => 'Curso',
    'current_page' => 'curso',
    'user_type' => 'student',
    'breadcrumbs' => [
        ['title' => 'Curso', 'url' => student_url()]
    ]
]);
?>