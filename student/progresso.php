<?php
// Arquivo atualizado automaticamente para o sistema de layout centralizado
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../classes/Progress.php';
require_once __DIR__ . '/../classes/Enrollment.php';
require_once __DIR__ . '/../classes/Course.php';

require_once __DIR__ . '/../includes/layout.php';

// Verificar permissões
requireLogin();

// Configurar layout
Layout::setTitle('Meu Progresso');
Layout::setCurrentPage('progresso');
Layout::setUserType('student');
Layout::addBreadcrumb('Meu Progresso', student_url());

// Adicionar CSS externo


// Adicionar JS externo


// Conteúdo da página
ob_start();
?>
<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../classes/Progress.php';
require_once __DIR__ . '/../classes/Enrollment.php';
require_once __DIR__ . '/../classes/Course.php';

// Verificar se está logado
requireLogin();

$database = new Database();
$db = $database->getConnection();
$progress = new Progress($db);
$enrollment = new Enrollment($db);
$course = new Course($db);

$user_id = $_SESSION['user_id'];
$message = '';
$message_type = '';

// Processar ação de progresso
if ($_POST && isset($_POST['action'])) {
    $action = $_POST['action'];
    $aula_id = $_POST['aula_id'] ?? null;
    $curso_id = $_POST['curso_id'] ?? null;
    
    switch ($action) {
        case 'mark_completed':
            if ($aula_id) {
                $progress->tempo_assistido = $_POST['tempo_assistido'] ?? 0;
                $progress->data_inicio = $_POST['data_inicio'] ?? date('Y-m-d H:i:s');
                $progress->data_conclusao = date('Y-m-d H:i:s');
                
                if ($progress->markAsCompleted($user_id, $aula_id)) {
                    $message = 'Aula marcada como concluída com sucesso!';
                    $message_type = 'success';
                } else {
                    $message = 'Erro ao marcar aula como concluída.';
                    $message_type = 'danger';
                }
            }
            break;
            
        case 'generate_certificate':
            if ($curso_id) {
                $result = $progress->generateCertificate($user_id, $curso_id);
                $message = $result['message'];
                $message_type = $result['success'] ? 'success' : 'danger';
            }
            break;
    }
}

// Obter estatísticas gerais do aluno
$student_stats = $progress->getStudentStats($user_id);

// Obter progresso de todos os cursos
$courses_progress = $progress->getAllCoursesProgress($user_id);
$courses_data = [];
while ($row = $courses_progress->fetch(PDO::FETCH_ASSOC)) {
    $courses_data[] = $row;
}

// Obter tempo de estudo por período (últimos 6 meses)
$study_time_monthly = $progress->getStudyTimeByPeriod($user_id, 'month');
$study_data = [];
while ($row = $study_time_monthly->fetch(PDO::FETCH_ASSOC)) {
    $study_data[] = $row;
}

// Obter ranking de progresso (top 10)
$ranking = $progress->getProgressRanking(null, 10);
$ranking_data = [];
while ($row = $ranking->fetch(PDO::FETCH_ASSOC)) {
    $ranking_data[] = $row;
}
?>

<?php
$page_title = 'Meu Progresso - Plataforma EAD';
$current_page = 'progresso';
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
                            <h2>Meu Progresso</h2>
                            <p class="text-muted mb-0">Acompanhe seu desempenho e conquistas</p>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-outline-primary" onclick="exportProgress()">
                                <i class="fas fa-download me-2"></i>Exportar Relatório
                            </button>
                        </div>
                    </div>

                    <!-- Messages -->
                    <?php if ($message): ?>
                        <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
                            <i class="fas fa-<?php echo $message_type === 'success' ? 'check-circle' : 'exclamation-triangle'; ?> me-2"></i>
                            <?php echo htmlspecialchars($message); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Statistics Cards -->
                    <div class="row mb-4">
                        <div class="col-md-3 mb-3">
                            <div class="stats-card p-4 text-center">
                                <div class="text-primary mb-2">
                                    <i class="fas fa-book fa-2x"></i>
                                </div>
                                <h3 class="mb-1"><?php echo $student_stats['cursos_matriculados'] ?? 0; ?></h3>
                                <p class="text-muted mb-0">Cursos Matriculados</p>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="stats-card p-4 text-center">
                                <div class="text-success mb-2">
                                    <i class="fas fa-check-circle fa-2x"></i>
                                </div>
                                <h3 class="mb-1"><?php echo $student_stats['aulas_concluidas'] ?? 0; ?></h3>
                                <p class="text-muted mb-0">Aulas Concluídas</p>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="stats-card p-4 text-center">
                                <div class="text-warning mb-2">
                                    <i class="fas fa-clock fa-2x"></i>
                                </div>
                                <h3 class="mb-1"><?php echo $progress->formatStudyTime($student_stats['tempo_total_estudo'] ?? 0); ?></h3>
                                <p class="text-muted mb-0">Tempo de Estudo</p>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="stats-card p-4 text-center">
                                <div class="text-info mb-2">
                                    <i class="fas fa-trophy fa-2x"></i>
                                </div>
                                <h3 class="mb-1"><?php echo number_format($student_stats['progresso_medio'] ?? 0, 1); ?>%</h3>
                                <p class="text-muted mb-0">Progresso Médio</p>
                            </div>
                        </div>
                    </div>

                    <!-- Tabs -->
                    <ul class="nav nav-tabs mb-4" id="progressTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="courses-tab" data-bs-toggle="tab" data-bs-target="#courses" type="button" role="tab">
                                <i class="fas fa-book me-2"></i>Meus Cursos
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="analytics-tab" data-bs-toggle="tab" data-bs-target="#analytics" type="button" role="tab">
                                <i class="fas fa-chart-bar me-2"></i>Análises
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="ranking-tab" data-bs-toggle="tab" data-bs-target="#ranking" type="button" role="tab">
                                <i class="fas fa-trophy me-2"></i>Ranking
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content" id="progressTabsContent">
                        <!-- Meus Cursos -->
                        <div class="tab-pane fade show active" id="courses" role="tabpanel">
                            <div class="p-4">
                                <h4>Progresso dos Cursos</h4>
                                
                                <?php if (empty($courses_data)): ?>
                                    <div class="text-center py-5">
                                        <i class="fas fa-book-open fa-4x text-muted mb-4"></i>
                                        <h4 class="text-muted">Nenhum curso encontrado</h4>
                                        <p class="text-muted">Você ainda não está matriculado em nenhum curso.</p>
                                        <a href="matriculas.php" class="btn btn-primary">
                                            <i class="fas fa-search me-2"></i>Ver Cursos Disponíveis
                                        </a>
                                    </div>
                                <?php else: ?>
                                    <div class="row">
                                        <?php foreach ($courses_data as $course): ?>
                                        <div class="col-md-6 col-lg-4 mb-4">
                                            <div class="progress-card p-4 h-100">
                                                <div class="d-flex justify-content-between align-items-start mb-3">
                                                    <h5 class="mb-0"><?php echo htmlspecialchars($course['titulo']); ?></h5>
                                                    <?php if ($course['progresso_percentual'] >= 100): ?>
                                                        <span class="achievement-badge">
                                                            <i class="fas fa-trophy me-1"></i>Concluído
                                                        </span>
                                                    <?php endif; ?>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <small class="text-muted">Progresso</small>
                                                        <small class="text-muted"><?php echo number_format($course['progresso_percentual'], 1); ?>%</small>
                                                    </div>
                                                    <div class="progress">
                                                        <div class="progress-bar progress-bar-custom" style="width: <?php echo $course['progresso_percentual']; ?>%"></div>
                                                    </div>
                                                </div>
                                                
                                                <div class="row text-center mb-3">
                                                    <div class="col-6">
                                                        <small class="text-muted d-block">Aulas Concluídas</small>
                                                        <strong><?php echo $course['aulas_concluidas']; ?>/<?php echo $course['total_aulas']; ?></strong>
                                                    </div>
                                                    <div class="col-6">
                                                        <small class="text-muted d-block">Tempo Assistido</small>
                                                        <strong><?php echo $progress->formatStudyTime($course['tempo_assistido']); ?></strong>
                                                    </div>
                                                </div>
                                                
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <a href="curso.php?id=<?php echo $course['id']; ?>" class="btn btn-primary btn-sm">
                                                        <i class="fas fa-play me-1"></i>Continuar
                                                    </a>
                                                    <?php if ($course['progresso_percentual'] >= 100): ?>
                                                        <form method="POST" class="d-inline">
                                                            <input type="hidden" name="action" value="generate_certificate">
                                                            <input type="hidden" name="curso_id" value="<?php echo $course['id']; ?>">
                                                            <button type="submit" class="btn btn-outline-success btn-sm">
                                                                <i class="fas fa-certificate me-1"></i>Certificado
                                                            </button>
                                                        </form>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Análises -->
                        <div class="tab-pane fade" id="analytics" role="tabpanel">
                            <div class="p-4">
                                <h4>Análises de Estudo</h4>
                                
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="card">
                                            <div class="card-header">
                                                <h5 class="mb-0">Tempo de Estudo por Mês</h5>
                                            </div>
                                            <div class="card-body">
                                                <div class="chart-container">
                                                    <canvas id="studyTimeChart"></canvas>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="card">
                                            <div class="card-header">
                                                <h5 class="mb-0">Resumo de Atividade</h5>
                                            </div>
                                            <div class="card-body">
                                                <div class="mb-3">
                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <small class="text-muted">Esta Semana</small>
                                                        <span class="time-badge"><?php echo $progress->formatStudyTime(0); ?></span>
                                                    </div>
                                                    <div class="progress" style="height: 6px;">
                                                        <div class="progress-bar bg-primary" style="width: 0%"></div>
                                                    </div>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <small class="text-muted">Este Mês</small>
                                                        <span class="time-badge"><?php echo $progress->formatStudyTime(0); ?></span>
                                                    </div>
                                                    <div class="progress" style="height: 6px;">
                                                        <div class="progress-bar bg-success" style="width: 0%"></div>
                                                    </div>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <small class="text-muted">Total</small>
                                                        <span class="time-badge"><?php echo $progress->formatStudyTime($student_stats['tempo_total_estudo'] ?? 0); ?></span>
                                                    </div>
                                                    <div class="progress" style="height: 6px;">
                                                        <div class="progress-bar bg-warning" style="width: 100%"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Ranking -->
                        <div class="tab-pane fade" id="ranking" role="tabpanel">
                            <div class="p-4">
                                <h4>Ranking de Alunos</h4>
                                <p class="text-muted">Top 10 alunos com melhor desempenho</p>
                                
                                <?php if (empty($ranking_data)): ?>
                                    <div class="text-center py-5">
                                        <i class="fas fa-trophy fa-4x text-muted mb-4"></i>
                                        <h4 class="text-muted">Nenhum dado de ranking</h4>
                                        <p class="text-muted">Os dados de ranking serão exibidos quando houver mais atividade.</p>
                                    </div>
                                <?php else: ?>
                                    <div class="row">
                                        <?php foreach ($ranking_data as $index => $student): ?>
                                        <div class="col-md-6 col-lg-4 mb-3">
                                            <div class="ranking-item p-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="ranking-position me-3">
                                                        <?php echo $index + 1; ?>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <h6 class="mb-1"><?php echo htmlspecialchars($student['nome']); ?></h6>
                                                        <small class="text-muted"><?php echo $student['aulas_concluidas']; ?> aulas concluídas</small>
                                                    </div>
                                                    <div class="text-end">
                                                        <div class="time-badge">
                                                            <?php echo $progress->formatStudyTime($student['tempo_estudo']); ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    
<?php include '../templates/footer.php'; ?>



<script>

        // Gráfico de tempo de estudo
        const studyData = <?php echo json_encode($study_data); ?>;
        const ctx = document.getElementById('studyTimeChart').getContext('2d');
        
        const labels = studyData.map(item => {
            const date = new Date(item.periodo + '-01');
            return date.toLocaleDateString('pt-BR', { month: 'short', year: 'numeric' });
        }).reverse();
        
        const data = studyData.map(item => Math.round(item.tempo_estudo / 3600)).reverse(); // Converter para horas
        
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Horas de Estudo',
                    data: data,
                    borderColor: '#667eea',
                    backgroundColor: 'rgba(102, 126, 234, 0.1)',
                    tension: 0.4,
                    fill: true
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
                        title: {
                            display: true,
                            text: 'Horas'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Período'
                        }
                    }
                }
            }
        });

        function exportProgress() {
            // Implementar exportação de relatório
            alert('Funcionalidade de exportação será implementada em breve!');
        }
    
</script>
<?php
$content = ob_get_clean();

// Renderizar layout
renderLayout($content, [
    'title' => 'Meu Progresso',
    'current_page' => 'progresso',
    'user_type' => 'student',
    'breadcrumbs' => [
        ['title' => 'Meu Progresso', 'url' => student_url()]
    ]
]);
?>