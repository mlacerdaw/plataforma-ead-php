<?php
// Arquivo atualizado automaticamente para o sistema de layout centralizado
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../classes/Course.php';
require_once __DIR__ . '/../classes/Classroom.php';

require_once __DIR__ . '/../includes/layout.php';

// Verificar permissões
requireLogin();

// Configurar layout
Layout::setTitle('Meu Dashboard');
Layout::setCurrentPage('dashboard');
Layout::setUserType('student');
Layout::addBreadcrumb('Meu Dashboard', student_url());

// Adicionar CSS externo
foreach (['https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css', '../assets/css/modern-theme.css'] as $css) { Layout::addCSS($css); }

// Adicionar JS externo
foreach (['https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js', '../assets/js/theme-toggle.js'] as $js) { Layout::addJS($js); }

// Obter dados do banco
$database = new Database();
$db = $database->getConnection();

// Dados do aluno
$matriculas = [];
$courses_data = [];
$total_progress = 0;
$average_progress = 0;

try {
    // Obter matrículas do aluno
    $stmt = $db->prepare("
        SELECT m.*, c.titulo as curso, t.nome as turma 
        FROM matriculas m 
        LEFT JOIN cursos c ON m.curso_id = c.id 
        LEFT JOIN turmas t ON m.turma_id = t.id 
        WHERE m.aluno_id = :aluno_id
    ");
    $stmt->bindParam(':aluno_id', $_SESSION['user_id']);
    $stmt->execute();
    $matriculas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Calcular progresso médio
    if (!empty($matriculas)) {
        $total_progress = array_sum(array_column($matriculas, 'progresso'));
        $total_courses = count($matriculas);
        $average_progress = $total_courses > 0 ? round($total_progress / $total_courses) : 0;
    }

    // Obter cursos disponíveis
    $stmt = $db->prepare("SELECT * FROM cursos WHERE ativo = 1 ORDER BY data_criacao DESC LIMIT 3");
    $stmt->execute();
    $courses_data = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    error_log("Erro ao obter dados do dashboard do aluno: " . $e->getMessage());
}

// Conteúdo da página
ob_start();
?>
<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="stat-card courses">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    <h6 class="text-muted mb-1">Cursos Matriculados</h6>
                    <h3 class="mb-0"><?php echo count($matriculas); ?></h3>
                </div>
                <div class="stat-icon text-primary">
                    <i class="fas fa-book"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card progress">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    <h6 class="text-muted mb-1">Progresso Médio</h6>
                    <h3 class="mb-0"><?php echo $average_progress; ?>%</h3>
                </div>
                <div class="stat-icon text-success">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card certificates">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    <h6 class="text-muted mb-1">Certificados</h6>
                    <h3 class="mb-0">0</h3>
                </div>
                <div class="stat-icon text-warning">
                    <i class="fas fa-certificate"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card time">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    <h6 class="text-muted mb-1">Horas Estudadas</h6>
                    <h3 class="mb-0">12h</h3>
                </div>
                <div class="stat-icon text-danger">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Meus Cursos -->
    <div class="col-md-8 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-book me-2"></i>Meus Cursos
                </h5>
            </div>
            <div class="card-body">
                <?php if (empty($matriculas)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-book fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Você ainda não está matriculado em nenhum curso</p>
                        <a href="cursos-disponiveis.php" class="btn btn-primary">
                            <i class="fas fa-search me-2"></i>Ver Cursos Disponíveis
                        </a>
                    </div>
                <?php else: ?>
                    <?php foreach ($matriculas as $matricula): ?>
                    <div class="border rounded p-3 mb-3">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h6 class="mb-1"><?php echo htmlspecialchars($matricula['curso']); ?></h6>
                                <small class="text-muted"><?php echo htmlspecialchars($matricula['turma']); ?></small>
                            </div>
                            <span class="badge bg-<?php echo $matricula['status'] === 'ativa' ? 'success' : 'secondary'; ?>">
                                <?php echo ucfirst($matricula['status']); ?>
                            </span>
                        </div>
                        <div class="progress mb-2" style="height: 8px;">
                            <div class="progress-bar bg-primary" role="progressbar" 
                                 style="width: <?php echo $matricula['progresso']; ?>%">
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted"><?php echo $matricula['progresso']; ?>% concluído</small>
                            <a href="curso.php?id=<?php echo $matricula['id']; ?>" class="btn btn-sm btn-primary">
                                <i class="fas fa-play me-1"></i>Continuar
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Cursos Disponíveis -->
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-plus-circle me-2"></i>Cursos Disponíveis
                </h5>
            </div>
            <div class="card-body">
                <?php if (empty($courses_data)): ?>
                    <p class="text-muted text-center py-3">Nenhum curso disponível</p>
                <?php else: ?>
                    <?php foreach (array_slice($courses_data, 0, 3) as $course): ?>
                    <div class="border rounded p-3 mb-3">
                        <h6 class="mb-1"><?php echo htmlspecialchars($course['titulo']); ?></h6>
                        <p class="text-muted small mb-2">
                            <?php echo htmlspecialchars(substr($course['descricao'], 0, 60)) . '...'; ?>
                        </p>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted"><?php echo $course['carga_horaria']; ?>h</small>
                            <span class="fw-bold text-primary">
                                R$ <?php echo number_format($course['preco'], 2, ',', '.'); ?>
                            </span>
                        </div>
                        <button class="btn btn-sm btn-outline-primary w-100 mt-2">
                            <i class="fas fa-eye me-1"></i>Ver Detalhes
                        </button>
                    </div>
                    <?php endforeach; ?>
                    <div class="text-center">
                        <a href="cursos-disponiveis.php" class="btn btn-sm btn-primary">
                            Ver Todos os Cursos
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Próximas Aulas -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-calendar-alt me-2"></i>Próximas Aulas
                </h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    Sistema de agendamento de aulas será implementado em breve.
                </div>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();

// Renderizar layout
renderLayout($content, [
    'title' => 'Meu Dashboard',
    'current_page' => 'dashboard',
    'user_type' => 'student',
    'breadcrumbs' => [
        ['title' => 'Meu Dashboard', 'url' => student_url()]
    ]
]);
?>