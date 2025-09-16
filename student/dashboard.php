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

// Conteúdo da página
ob_start();
?>
<!-- Sidebar -->
        
            <nav class="sidebar-nav">
                <a class="nav-link active" href="dashboard.php">
                    <i class="fas fa-tachometer-alt"></i>Dashboard
                </a>
                <a class="nav-link" href="meus-cursos.php">
                    <i class="fas fa-book"></i>Meus Cursos
                </a>
                <a class="nav-link" href="cursos-disponiveis.php">
                    <i class="fas fa-search"></i>Cursos Disponíveis
                </a>
                <a class="nav-link" href="progresso.php">
                    <i class="fas fa-chart-line"></i>Meu Progresso
                </a>
                <a class="nav-link" href="certificados.php">
                    <i class="fas fa-certificate"></i>Certificados
                </a>
                <a class="nav-link" href="perfil.php">
                    <i class="fas fa-user"></i>Meu Perfil
                </a>
                <a class="nav-link" href="../logout.php">
                    <i class="fas fa-sign-out-alt"></i>Sair
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            
                    <div>
                        <span class="badge bg-info fs-6">
                            <i class="fas fa-user-graduate me-1"></i>Aluno
                        </span>
                    </div>
                </div>
            </div>

            

                    <!-- Statistics Cards -->
                    <div class="row mb-4">
                        <div class="col-md-3 mb-3">
                            <div class="stat-card courses">
                                <div class="flex-grow-1">
                                    <h6 class="text-muted mb-1">Cursos Matriculados</h6>
                                    <h3 class="mb-0"><?php echo count($matriculas); ?></h3>
                                </div>
                                <div class="stat-icon text-primary">
                                    <i class="fas fa-book"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="stat-card progress">
                                <div class="flex-grow-1">
                                    <h6 class="text-muted mb-1">Progresso Médio</h6>
                                    <h3 class="mb-0"><?php 
$total_progress = array_sum(array_column($matriculas, 'progresso'));
$total_courses = count($matriculas);
$average_progress = $total_courses > 0 ? round($total_progress / $total_courses) : 0;
echo $average_progress . '%';
?></h3>
                                </div>
                                <div class="stat-icon text-success">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="stat-card certificates">
                                <div class="flex-grow-1">
                                    <h6 class="text-muted mb-1">Certificados</h6>
                                    <h3 class="mb-0">0</h3>
                                </div>
                                <div class="stat-icon text-warning">
                                    <i class="fas fa-certificate"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="stat-card time">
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
                                                    <h6 class="mb-1"><?php echo $matricula['curso']; ?></h6>
                                                    <small class="text-muted"><?php echo $matricula['turma']; ?></small>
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
            </div>
        </div>
    </div>

<style>

        .main-layout {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1000;
        }
        .main-content {
            margin-left: 280px;
            flex: 1;
        }
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            .sidebar.open {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
        }
    
</style>

<script>


</script>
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