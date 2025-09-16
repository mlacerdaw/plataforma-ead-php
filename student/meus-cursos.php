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
Layout::setTitle('Meus Cursos');
Layout::setCurrentPage('meus-cursos');
Layout::setUserType('student');
Layout::addBreadcrumb('Meus Cursos', student_url());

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

$database = new Database();
$db = $database->getConnection();
$course = new Course($db);

// Simular dados dos cursos do aluno
$meus_cursos = [
    [
        'id' => 1,
        'titulo' => 'PHP para Iniciantes',
        'descricao' => 'Aprenda PHP do zero com exemplos práticos',
        'carga_horaria' => 40,
        'progresso' => 25,
        'status' => 'ativa',
        'data_inicio' => '2024-01-15',
        'aulas' => [
            ['id' => 1, 'titulo' => 'Introdução ao PHP', 'concluida' => true],
            ['id' => 2, 'titulo' => 'Variáveis e Tipos de Dados', 'concluida' => true],
            ['id' => 3, 'titulo' => 'Estruturas de Controle', 'concluida' => false],
            ['id' => 4, 'titulo' => 'Funções em PHP', 'concluida' => false],
            ['id' => 5, 'titulo' => 'Arrays e Loops', 'concluida' => false]
        ]
    ],
    [
        'id' => 2,
        'titulo' => 'Desenvolvimento Web Completo',
        'descricao' => 'HTML, CSS, JavaScript e PHP',
        'carga_horaria' => 80,
        'progresso' => 0,
        'status' => 'ativa',
        'data_inicio' => '2024-02-01',
        'aulas' => [
            ['id' => 6, 'titulo' => 'HTML Básico', 'concluida' => false],
            ['id' => 7, 'titulo' => 'CSS para Estilização', 'concluida' => false],
            ['id' => 8, 'titulo' => 'JavaScript Fundamentos', 'concluida' => false],
            ['id' => 9, 'titulo' => 'PHP Backend', 'concluida' => false],
            ['id' => 10, 'titulo' => 'Projeto Final', 'concluida' => false]
        ]
    ]
];
?>

<?php
$page_title = 'Meus Cursos - Plataforma EAD';
$current_page = 'meus-cursos';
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
                            <h2>Meus Cursos</h2>
                            <p class="text-muted mb-0">Acompanhe seu progresso e continue seus estudos</p>
                        </div>
                    </div>

                    <!-- Courses List -->
                    <?php if (empty($meus_cursos)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-book fa-4x text-muted mb-4"></i>
                            <h4 class="text-muted">Nenhum curso encontrado</h4>
                            <p class="text-muted">Você ainda não está matriculado em nenhum curso.</p>
                            <a href="cursos-disponiveis.php" class="btn btn-primary">
                                <i class="fas fa-search me-2"></i>Ver Cursos Disponíveis
                            </a>
                        </div>
                    <?php else: ?>
                        <?php foreach ($meus_cursos as $curso): ?>
                        <div class="course-card mb-4">
                            <div class="card-body p-4">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <div>
                                                <h4 class="mb-1"><?php echo htmlspecialchars($curso['titulo']); ?></h4>
                                                <p class="text-muted mb-2"><?php echo htmlspecialchars($curso['descricao']); ?></p>
                                                <div class="d-flex align-items-center">
                                                    <span class="badge bg-<?php echo $curso['status'] === 'ativa' ? 'success' : 'secondary'; ?> me-2">
                                                        <?php echo ucfirst($curso['status']); ?>
                                                    </span>
                                                    <small class="text-muted">
                                                        <i class="fas fa-clock me-1"></i><?php echo $curso['carga_horaria']; ?>h
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Progress Bar -->
                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <small class="text-muted">Progresso do Curso</small>
                                                <small class="fw-bold"><?php echo $curso['progresso']; ?>%</small>
                                            </div>
                                            <div class="progress" style="height: 10px;">
                                                <div class="progress-bar bg-primary" role="progressbar" 
                                                     style="width: <?php echo $curso['progresso']; ?>%">
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Lessons List -->
                                        <div class="mb-3">
                                            <h6 class="mb-3">Aulas do Curso</h6>
                                            <?php foreach ($curso['aulas'] as $index => $aula): ?>
                                            <div class="lesson-item <?php echo $aula['concluida'] ? 'completed' : ($index === 2 ? 'current' : ''); ?>">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div class="d-flex align-items-center">
                                                        <i class="fas fa-<?php echo $aula['concluida'] ? 'check-circle text-success' : ($index === 2 ? 'play-circle text-primary' : 'circle text-muted'); ?> me-2"></i>
                                                        <span class="<?php echo $aula['concluida'] ? 'text-decoration-line-through text-muted' : ''; ?>">
                                                            <?php echo htmlspecialchars($aula['titulo']); ?>
                                                        </span>
                                                    </div>
                                                    <?php if ($aula['concluida']): ?>
                                                        <span class="badge bg-success">Concluída</span>
                                                    <?php elseif ($index === 2): ?>
                                                        <span class="badge bg-primary">Atual</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-secondary">Pendente</span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4">
                                        <div class="text-center">
                                            <div class="mb-3">
                                                <div class="position-relative d-inline-block">
                                                    <svg width="120" height="120" class="progress-ring">
                                                        <circle cx="60" cy="60" r="50" fill="none" stroke="#e9ecef" stroke-width="8"/>
                                                        <circle cx="60" cy="60" r="50" fill="none" stroke="#007bff" stroke-width="8" 
                                                                stroke-dasharray="<?php echo 2 * 3.14159 * 50; ?>" 
                                                                stroke-dashoffset="<?php echo 2 * 3.14159 * 50 * (1 - $curso['progresso'] / 100); ?>"
                                                                stroke-linecap="round" transform="rotate(-90 60 60)"/>
                                                    </svg>
                                                    <div class="position-absolute top-50 start-50 translate-middle">
                                                        <h3 class="mb-0"><?php echo $curso['progresso']; ?>%</h3>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="d-grid gap-2">
                                                <?php if ($curso['progresso'] > 0): ?>
                                                    <a href="curso.php?id=<?php echo $curso['id']; ?>" class="btn btn-primary">
                                                        <i class="fas fa-play me-2"></i>Continuar Curso
                                                    </a>
                                                <?php else: ?>
                                                    <a href="curso.php?id=<?php echo $curso['id']; ?>" class="btn btn-primary">
                                                        <i class="fas fa-play me-2"></i>Iniciar Curso
                                                    </a>
                                                <?php endif; ?>
                                                
                                                <button class="btn btn-outline-secondary">
                                                    <i class="fas fa-download me-2"></i>Material de Apoio
                                                </button>
                                                
                                                <?php if ($curso['progresso'] === 100): ?>
                                                    <button class="btn btn-success">
                                                        <i class="fas fa-certificate me-2"></i>Emitir Certificado
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    
<?php include '../templates/footer.php'; ?>




<?php
$content = ob_get_clean();

// Renderizar layout
renderLayout($content, [
    'title' => 'Meus Cursos',
    'current_page' => 'meus-cursos',
    'user_type' => 'student',
    'breadcrumbs' => [
        ['title' => 'Meus Cursos', 'url' => student_url()]
    ]
]);
?>