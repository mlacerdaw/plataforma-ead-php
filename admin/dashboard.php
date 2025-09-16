<?php
// Arquivo atualizado automaticamente para o sistema de layout centralizado
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../classes/User.php';
require_once __DIR__ . '/../classes/Course.php';
require_once __DIR__ . '/../classes/Classroom.php';

require_once __DIR__ . '/../includes/layout.php';

// Verificar permissões
requireAdmin();

// Configurar layout
Layout::setTitle('Dashboard Administrativo');
Layout::setCurrentPage('dashboard');
Layout::setUserType('admin');
Layout::addBreadcrumb('Dashboard Administrativo', admin_url());

// Adicionar CSS externo
foreach (['https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css', '../assets/css/modern-theme.css'] as $css) { Layout::addCSS($css); }

// Adicionar JS externo
foreach (['https://cdn.jsdelivr.net/npm/chart.js', 'https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js', '../assets/js/theme-toggle.js'] as $js) { Layout::addJS($js); }

// Obter dados do banco
$database = new Database();
$db = $database->getConnection();

// Estatísticas básicas
$active_students = 0;
$total_users = 0;
$active_courses = 0;
$total_courses = 0;
$active_enrollments = 0;
$active_classrooms = 0;
$total_revenue = 0;
$monthly_enrollments = [];
$notifications = [];
$popular_courses = [];
$student_progress = [];

try {
    // Contar usuários
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM usuarios WHERE ativo = 1");
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $active_students = $result['total'];
    $total_users = $result['total'];

    // Contar cursos
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM cursos WHERE ativo = 1");
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $active_courses = $result['total'];
    $total_courses = $result['total'];

    // Contar turmas
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM turmas WHERE ativo = 1");
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $active_classrooms = $result['total'];

    // Contar matrículas
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM matriculas WHERE status = 'ativa'");
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $active_enrollments = $result['total'];

    // Calcular receita
    $stmt = $db->prepare("SELECT SUM(preco) as total FROM cursos WHERE ativo = 1");
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $total_revenue = $result['total'] ?? 0;

    // Matrículas por mês (últimos 6 meses)
    $stmt = $db->prepare("
        SELECT DATE_FORMAT(data_matricula, '%Y-%m') as mes, COUNT(*) as total 
        FROM matriculas 
        WHERE data_matricula >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
        GROUP BY mes 
        ORDER BY mes
    ");
    $stmt->execute();
    $monthly_enrollments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Notificações básicas
    $notifications = [
        [
            'type' => 'info',
            'icon' => 'fas fa-info-circle',
            'title' => 'Sistema Ativo',
            'message' => 'Plataforma funcionando normalmente',
            'time' => date('H:i')
        ]
    ];

    // Cursos populares (simulado)
    $popular_courses = [];

    // Progresso dos alunos (simulado)
    $student_progress = [];

} catch (Exception $e) {
    error_log("Erro ao obter dados do dashboard: " . $e->getMessage());
}

// Conteúdo da página
ob_start();
?>
<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="stat-card users">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    <h6 class="text-muted mb-1">Alunos Ativos</h6>
                    <h3 class="mb-0"><?php echo $active_students; ?></h3>
                    <small class="text-muted"><?php echo $total_users; ?> total</small>
                </div>
                <div class="stat-icon text-success">
                    <i class="fas fa-user-graduate"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card courses">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    <h6 class="text-muted mb-1">Cursos Ativos</h6>
                    <h3 class="mb-0"><?php echo $active_courses; ?></h3>
                    <small class="text-muted"><?php echo $total_courses; ?> total</small>
                </div>
                <div class="stat-icon text-primary">
                    <i class="fas fa-book"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card classrooms">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    <h6 class="text-muted mb-1">Matrículas Ativas</h6>
                    <h3 class="mb-0"><?php echo $active_enrollments; ?></h3>
                    <small class="text-muted"><?php echo $active_classrooms; ?> turmas</small>
                </div>
                <div class="stat-icon text-warning">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card income">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    <h6 class="text-muted mb-1">Receita Potencial</h6>
                    <h3 class="mb-0">R$ <?php echo number_format($total_revenue, 2, ',', '.'); ?></h3>
                    <small class="text-muted">Cursos ativos</small>
                </div>
                <div class="stat-icon text-danger">
                    <i class="fas fa-dollar-sign"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row mb-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-line me-2"></i>Matrículas por Mês
                </h5>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="enrollmentsChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-bell me-2"></i>Notificações
                </h5>
            </div>
            <div class="card-body">
                <?php foreach ($notifications as $notification): ?>
                <div class="notification-item <?php echo $notification['type']; ?>">
                    <div class="d-flex align-items-start">
                        <div class="me-3">
                            <i class="<?php echo $notification['icon']; ?> text-<?php echo $notification['type']; ?>"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1"><?php echo $notification['title']; ?></h6>
                            <p class="mb-1 small"><?php echo $notification['message']; ?></p>
                            <small class="text-muted"><?php echo $notification['time']; ?></small>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Cursos Mais Populares -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-trophy me-2"></i>Cursos Mais Populares
                    </h5>
                    <a href="cursos.php" class="btn btn-sm btn-primary">
                        <i class="fas fa-plus me-1"></i>Novo Curso
                    </a>
                </div>
            </div>
            <div class="card-body">
                <?php if (empty($popular_courses)): ?>
                    <p class="text-muted text-center py-3">Nenhum curso com matrículas</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Curso</th>
                                    <th>Matrículas</th>
                                    <th>Preço</th>
                                    <th>Receita</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($popular_courses as $course): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($course['titulo']); ?></td>
                                    <td>
                                        <span class="badge bg-primary"><?php echo $course['matriculas']; ?></span>
                                    </td>
                                    <td>R$ <?php echo number_format($course['preco'], 2, ',', '.'); ?></td>
                                    <td>R$ <?php echo number_format($course['preco'] * $course['matriculas'], 2, ',', '.'); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Progresso dos Alunos -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-pie me-2"></i>Progresso dos Alunos
                    </h5>
                    <a href="alunos.php" class="btn btn-sm btn-primary">
                        <i class="fas fa-eye me-1"></i>Ver Todos
                    </a>
                </div>
            </div>
            <div class="card-body">
                <?php if (empty($student_progress)): ?>
                    <p class="text-muted text-center py-3">Nenhum progresso registrado</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Aluno</th>
                                    <th>Curso</th>
                                    <th>Progresso</th>
                                    <th>%</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($student_progress as $progress): ?>
                                <?php 
                                    $percentage = $progress['total_aulas'] > 0 ? 
                                        round(($progress['aulas_concluidas'] / $progress['total_aulas']) * 100, 1) : 0;
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($progress['nome']); ?></td>
                                    <td><?php echo htmlspecialchars($progress['curso']); ?></td>
                                    <td>
                                        <div class="progress" style="height: 8px;">
                                            <div class="progress-bar bg-success" role="progressbar" 
                                                 style="width: <?php echo $percentage; ?>%"></div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php echo $percentage >= 80 ? 'success' : ($percentage >= 50 ? 'warning' : 'danger'); ?>">
                                            <?php echo $percentage; ?>%
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
.chart-container {
    position: relative;
    height: 300px;
    margin: 1rem 0;
}
</style>

<script>
// Gráfico de matrículas por mês
const enrollmentsData = <?php echo json_encode($monthly_enrollments); ?>;
const months = enrollmentsData.map(item => {
    const date = new Date(item.mes + '-01');
    return date.toLocaleDateString('pt-BR', { month: 'short', year: 'numeric' });
});
const enrollments = enrollmentsData.map(item => item.total);

const ctx = document.getElementById('enrollmentsChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: months,
        datasets: [{
            label: 'Matrículas',
            data: enrollments,
            borderColor: 'rgb(102, 126, 234)',
            backgroundColor: 'rgba(102, 126, 234, 0.1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointBackgroundColor: 'rgb(102, 126, 234)',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointRadius: 6
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: 'rgba(0,0,0,0.1)'
                },
                ticks: {
                    stepSize: 1
                }
            },
            x: {
                grid: {
                    display: false
                }
            }
        },
        elements: {
            point: {
                hoverRadius: 8
            }
        }
    }
});

// Animações dos cards de estatísticas
document.addEventListener('DOMContentLoaded', function() {
    const statCards = document.querySelectorAll('.stat-card');
    statCards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        setTimeout(() => {
            card.style.transition = 'all 0.6s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });
});
</script>
<?php
$content = ob_get_clean();

// Renderizar layout
renderLayout($content, [
    'title' => 'Dashboard Administrativo',
    'current_page' => 'dashboard',
    'user_type' => 'admin',
    'breadcrumbs' => [
        ['title' => 'Dashboard Administrativo', 'url' => admin_url()]
    ]
]);
?>