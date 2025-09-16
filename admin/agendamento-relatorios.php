<?php
// Arquivo atualizado automaticamente para o sistema de layout centralizado
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';

require_once __DIR__ . '/../includes/layout.php';

// Verificar permissões
requireAdmin();

// Configurar layout
Layout::setTitle('Agendamento de Relatórios');
Layout::setCurrentPage('agendamento');
Layout::setUserType('admin');
Layout::addBreadcrumb('Agendamento de Relatórios', admin_url());

// Adicionar CSS externo
foreach (['https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css', '../assets/css/modern-theme.css'] as $css) { Layout::addCSS($css); }

// Adicionar JS externo
foreach (['https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js', '../assets/js/theme-toggle.js'] as $js) { Layout::addJS($js); }

// Conteúdo da página
ob_start();
?>
<!-- Sidebar -->
        
            <nav class="sidebar-nav">
                <a class="nav-link" href="dashboard.php">
                    <i class="fas fa-tachometer-alt"></i>Dashboard
                </a>
                <a class="nav-link" href="cursos.php">
                    <i class="fas fa-book"></i>Cursos
                </a>
                <a class="nav-link" href="aulas.php">
                    <i class="fas fa-play-circle"></i>Aulas
                </a>
                <a class="nav-link" href="quizzes.php">
                    <i class="fas fa-question-circle"></i>Quizzes
                </a>
                <a class="nav-link" href="turmas.php">
                    <i class="fas fa-users"></i>Turmas
                </a>
                <a class="nav-link" href="alunos.php">
                    <i class="fas fa-user-graduate"></i>Alunos
                </a>
                <a class="nav-link" href="bi-dashboard.php">
                    <i class="fas fa-chart-line"></i>Dashboard BI
                </a>
                <a class="nav-link" href="relatorios.php">
                    <i class="fas fa-file-chart-line"></i>Relatórios
                </a>
                <a class="nav-link active" href="agendamento-relatorios.php">
                    <i class="fas fa-clock"></i>Agendamento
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
            <!-- Header -->
            <div class="schedule-header">
                <div class="container-fluid">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h1 class="mb-2">
                                <i class="fas fa-clock me-3"></i>Agendamento de Relatórios
                            </h1>
                            <p class="mb-0 opacity-75">Configure relatórios automáticos e receba por email</p>
                        </div>
                        <div class="col-md-4 text-end">
                            <button class="btn btn-light" data-bs-toggle="modal" data-bs-target="#scheduleModal">
                                <i class="fas fa-plus me-2"></i>Novo Agendamento
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container-fluid">
                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        Agendamento criado com sucesso!
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Lista de Agendamentos -->
                <div class="row">
                    <div class="col-12">
                        <h5 class="mb-3">
                            <i class="fas fa-list me-2"></i>Agendamentos Configurados
                        </h5>
                        
                        <?php if (empty($schedules)): ?>
                            <div class="schedule-card text-center py-5">
                                <i class="fas fa-clock fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">Nenhum agendamento configurado</h5>
                                <p class="text-muted">Crie seu primeiro agendamento para receber relatórios automáticos</p>
                                <button class="btn btn-schedule" data-bs-toggle="modal" data-bs-target="#scheduleModal">
                                    <i class="fas fa-plus me-2"></i>Criar Agendamento
                                </button>
                            </div>
                        <?php else: ?>
                            <?php foreach ($schedules as $schedule): ?>
                                <div class="schedule-item <?php echo $schedule['active'] ? '' : 'inactive'; ?>">
                                    <div class="row align-items-center">
                                        <div class="col-md-3">
                                            <h6 class="mb-1"><?php echo htmlspecialchars($schedule['name']); ?></h6>
                                            <small class="text-muted"><?php echo htmlspecialchars($schedule['email']); ?></small>
                                        </div>
                                        <div class="col-md-2">
                                            <span class="badge bg-primary"><?php echo ucfirst($schedule['report_type']); ?></span>
                                        </div>
                                        <div class="col-md-2">
                                            <span class="frequency-badge frequency-<?php echo $schedule['frequency']; ?>">
                                                <?php echo ucfirst($schedule['frequency']); ?>
                                            </span>
                                        </div>
                                        <div class="col-md-2">
                                            <small class="text-muted">
                                                <i class="fas fa-clock me-1"></i>
                                                <?php echo date('H:i', strtotime($schedule['time'])); ?>
                                            </small>
                                        </div>
                                        <div class="col-md-2">
                                            <span class="status-badge status-<?php echo $schedule['active'] ? 'active' : 'inactive'; ?>">
                                                <?php echo $schedule['active'] ? 'Ativo' : 'Inativo'; ?>
                                            </span>
                                        </div>
                                        <div class="col-md-1">
                                            <div class="btn-group">
                                                <button class="btn btn-sm btn-outline-primary" onclick="toggleSchedule(<?php echo $schedule['id']; ?>)">
                                                    <i class="fas fa-<?php echo $schedule['active'] ? 'pause' : 'play'; ?>"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-danger" onclick="deleteSchedule(<?php echo $schedule['id']; ?>)">
                                                    <i class="fas fa-trash"></i>
                                                </button>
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
    </div>

    <!-- Modal de Criação -->
    <div class="modal fade" id="scheduleModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-plus me-2"></i>Novo Agendamento
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <input type="hidden" name="action" value="create">
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nome do Agendamento</label>
                                <input type="text" class="form-control" name="name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email de Destino</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Tipo de Relatório</label>
                                <select class="form-select" name="report_type" required>
                                    <option value="enrollments">Matrículas</option>
                                    <option value="students">Alunos</option>
                                    <option value="courses">Cursos</option>
                                    <option value="progress">Progresso</option>
                                    <option value="revenue">Receita</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Frequência</label>
                                <select class="form-select" name="frequency" required>
                                    <option value="daily">Diário</option>
                                    <option value="weekly">Semanal</option>
                                    <option value="monthly">Mensal</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Horário</label>
                                <input type="time" class="form-control" name="time" required>
                            </div>
                            
                            <!-- Filtros -->
                            <div class="col-12">
                                <h6 class="mb-3">Filtros (Opcional)</h6>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Curso</label>
                                        <select class="form-select" name="filters[course_id]">
                                            <option value="">Todos os cursos</option>
                                            <?php foreach ($courses_list as $course): ?>
                                            <option value="<?php echo $course['id']; ?>">
                                                <?php echo htmlspecialchars($course['titulo']); ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Aluno</label>
                                        <select class="form-select" name="filters[student_id]">
                                            <option value="">Todos os alunos</option>
                                            <?php foreach ($students_list as $student): ?>
                                            <option value="<?php echo $student['id']; ?>">
                                                <?php echo htmlspecialchars($student['nome']); ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Data Inicial</label>
                                        <input type="date" class="form-control" name="filters[start_date]">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Data Final</label>
                                        <input type="date" class="form-control" name="filters[end_date]">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-schedule">
                            <i class="fas fa-save me-2"></i>Criar Agendamento
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

<style>

        .schedule-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
        }
        .schedule-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            margin-bottom: 1.5rem;
        }
        .schedule-item {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            margin-bottom: 1rem;
            border-left: 4px solid #667eea;
        }
        .schedule-item.inactive {
            border-left-color: #dc3545;
            opacity: 0.7;
        }
        .frequency-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .frequency-daily { background: #d4edda; color: #155724; }
        .frequency-weekly { background: #d1ecf1; color: #0c5460; }
        .frequency-monthly { background: #fff3cd; color: #856404; }
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .status-active { background: #d4edda; color: #155724; }
        .status-inactive { background: #f8d7da; color: #721c24; }
        .modal-content {
            border-radius: 15px;
            border: none;
        }
        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0;
        }
        .btn-schedule {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 50px;
            font-weight: 600;
        }
        .btn-schedule:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }
    
</style>

<script>



        function toggleSchedule(id) {
            if (confirm('Deseja alterar o status deste agendamento?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="action" value="toggle">
                    <input type="hidden" name="schedule_id" value="${id}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }

        function deleteSchedule(id) {
            if (confirm('Deseja excluir este agendamento? Esta ação não pode ser desfeita.')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="schedule_id" value="${id}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }

        // Animações
        document.addEventListener('DOMContentLoaded', function() {
            const items = document.querySelectorAll('.schedule-item, .schedule-card');
            items.forEach((item, index) => {
                item.style.opacity = '0';
                item.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    item.style.transition = 'all 0.6s ease';
                    item.style.opacity = '1';
                    item.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });
    
</script>
<?php
$content = ob_get_clean();

// Renderizar layout
renderLayout($content, [
    'title' => 'Agendamento de Relatórios',
    'current_page' => 'agendamento',
    'user_type' => 'admin',
    'breadcrumbs' => [
        ['title' => 'Agendamento de Relatórios', 'url' => admin_url()]
    ]
]);
?>