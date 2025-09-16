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
Layout::setTitle('Dashboard BI');
Layout::setCurrentPage('bi-dashboard');
Layout::setUserType('admin');
Layout::addBreadcrumb('Dashboard BI', admin_url());

// Adicionar CSS externo
foreach (['https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css', '../assets/css/modern-theme.css'] as $css) { Layout::addCSS($css); }

// Adicionar JS externo
foreach (['https://cdn.jsdelivr.net/npm/chart.js', 'https://cdn.jsdelivr.net/npm/date-fns@2.29.3/index.min.js', 'https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js', '../assets/js/theme-toggle.js'] as $js) { Layout::addJS($js); }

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
                <a class="nav-link active" href="bi-dashboard.php">
                    <i class="fas fa-chart-line"></i>Dashboard BI
                </a>
                <a class="nav-link" href="relatorios.php">
                    <i class="fas fa-file-chart-line"></i>Relatórios
                </a>
                <a class="nav-link" href="agendamento-relatorios.php">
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
            <!-- Header BI -->
            <div class="bi-header">
                <div class="container-fluid">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h1 class="mb-2">
                                <i class="fas fa-chart-line me-3"></i>Business Intelligence
                            </h1>
                            <p class="mb-0 opacity-75">Análise avançada de dados e métricas da plataforma EAD</p>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="d-flex justify-content-end gap-2">
                                <button class="btn btn-light" onclick="refreshData()">
                                    <i class="fas fa-sync-alt me-2"></i>Atualizar
                                </button>
                                <button class="btn btn-outline-light" onclick="exportReport()">
                                    <i class="fas fa-download me-2"></i>Exportar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container-fluid">
                <!-- Filtros -->
                <div class="filter-section">
                    <h5 class="mb-3">
                        <i class="fas fa-filter me-2"></i>Filtros de Análise
                    </h5>
                    <form method="GET" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Período Inicial</label>
                            <input type="date" class="form-control" name="start_date" value="<?php echo $start_date; ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Período Final</label>
                            <input type="date" class="form-control" name="end_date" value="<?php echo $end_date; ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Curso</label>
                            <select class="form-select" name="course_id">
                                <option value="">Todos os cursos</option>
                                <?php foreach ($courses_list as $course): ?>
                                <option value="<?php echo $course['id']; ?>" <?php echo $course_filter == $course['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($course['titulo']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Aluno</label>
                            <select class="form-select" name="student_id">
                                <option value="">Todos os alunos</option>
                                <?php foreach ($students_list as $student): ?>
                                <option value="<?php echo $student['id']; ?>" <?php echo $student_filter == $student['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($student['nome']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search me-2"></i>Aplicar Filtros
                            </button>
                            <a href="bi-dashboard.php" class="btn btn-outline-secondary ms-2">
                                <i class="fas fa-times me-2"></i>Limpar
                            </a>
                        </div>
                    </form>
                </div>

                <!-- KPIs Principais -->
                <div class="kpi-grid">
                    <div class="metric-card">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <div class="metric-label">Alunos Ativos</div>
                                <div class="metric-value text-primary"><?php echo number_format($metrics['total_alunos_ativos']); ?></div>
                                <div class="trend-indicator trend-up">
                                    <i class="fas fa-arrow-up me-1"></i>+12% vs mês anterior
                                </div>
                            </div>
                            <div class="text-primary">
                                <i class="fas fa-user-graduate fa-3x opacity-50"></i>
                            </div>
                        </div>
                    </div>

                    <div class="metric-card">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <div class="metric-label">Cursos Ativos</div>
                                <div class="metric-value text-success"><?php echo number_format($metrics['total_cursos_ativos']); ?></div>
                                <div class="trend-indicator trend-stable">
                                    <i class="fas fa-minus me-1"></i>Estável
                                </div>
                            </div>
                            <div class="text-success">
                                <i class="fas fa-book fa-3x opacity-50"></i>
                            </div>
                        </div>
                    </div>

                    <div class="metric-card">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <div class="metric-label">Matrículas Ativas</div>
                                <div class="metric-value text-warning"><?php echo number_format($metrics['total_matriculas_ativas']); ?></div>
                                <div class="trend-indicator trend-up">
                                    <i class="fas fa-arrow-up me-1"></i>+8% vs mês anterior
                                </div>
                            </div>
                            <div class="text-warning">
                                <i class="fas fa-chalkboard-teacher fa-3x opacity-50"></i>
                            </div>
                        </div>
                    </div>

                    <div class="metric-card">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <div class="metric-label">Taxa de Conclusão</div>
                                <div class="metric-value text-info"><?php echo number_format(($metrics['total_conclusoes'] / max($metrics['total_matriculas_ativas'], 1)) * 100, 1); ?>%</div>
                                <div class="trend-indicator trend-up">
                                    <i class="fas fa-arrow-up me-1"></i>+5% vs mês anterior
                                </div>
                            </div>
                            <div class="text-info">
                                <i class="fas fa-trophy fa-3x opacity-50"></i>
                            </div>
                        </div>
                    </div>

                    <div class="metric-card">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <div class="metric-label">Receita Potencial</div>
                                <div class="metric-value text-danger">R$ <?php echo number_format($metrics['receita_potencial'], 2, ',', '.'); ?></div>
                                <div class="trend-indicator trend-up">
                                    <i class="fas fa-arrow-up me-1"></i>+15% vs mês anterior
                                </div>
                            </div>
                            <div class="text-danger">
                                <i class="fas fa-dollar-sign fa-3x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Gráficos -->
                <div class="row">
                    <!-- Gráfico de Matrículas -->
                    <div class="col-md-8">
                        <div class="chart-card">
                            <h5 class="mb-3">
                                <i class="fas fa-chart-line me-2"></i>Evolução de Matrículas
                            </h5>
                            <div class="chart-container">
                                <canvas id="enrollmentsChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Análise de Retenção -->
                    <div class="col-md-4">
                        <div class="chart-card">
                            <h5 class="mb-3">
                                <i class="fas fa-chart-pie me-2"></i>Status de Engajamento
                            </h5>
                            <div class="chart-container">
                                <canvas id="retentionChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Gráfico de Receita -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="chart-card">
                            <h5 class="mb-3">
                                <i class="fas fa-chart-bar me-2"></i>Evolução da Receita
                            </h5>
                            <div class="chart-container">
                                <canvas id="revenueChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Gráfico de Engajamento -->
                    <div class="col-md-6">
                        <div class="chart-card">
                            <h5 class="mb-3">
                                <i class="fas fa-chart-area me-2"></i>Atividade dos Alunos
                            </h5>
                            <div class="chart-container">
                                <canvas id="engagementChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabelas de Dados -->
                <div class="row">
                    <!-- Cursos Mais Populares -->
                    <div class="col-md-6">
                        <div class="table-modern">
                            <div class="p-3 border-bottom">
                                <h5 class="mb-0">
                                    <i class="fas fa-trophy me-2"></i>Cursos Mais Populares
                                </h5>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Curso</th>
                                            <th>Matrículas</th>
                                            <th>Taxa Conclusão</th>
                                            <th>Receita</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($popular_courses as $course): ?>
                                        <tr>
                                            <td>
                                                <div class="fw-bold"><?php echo htmlspecialchars($course['titulo']); ?></div>
                                                <small class="text-muted">R$ <?php echo number_format($course['preco'], 2, ',', '.'); ?></small>
                                            </td>
                                            <td>
                                                <span class="badge bg-primary"><?php echo $course['total_matriculas']; ?></span>
                                            </td>
                                            <td>
                                                <span class="badge bg-<?php echo $course['taxa_conclusao'] >= 70 ? 'success' : ($course['taxa_conclusao'] >= 50 ? 'warning' : 'danger'); ?>">
                                                    <?php echo $course['taxa_conclusao']; ?>%
                                                </span>
                                            </td>
                                            <td>
                                                <strong>R$ <?php echo number_format($course['receita_gerada'], 2, ',', '.'); ?></strong>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Alunos com Baixo Engajamento -->
                    <div class="col-md-6">
                        <div class="table-modern">
                            <div class="p-3 border-bottom">
                                <h5 class="mb-0">
                                    <i class="fas fa-exclamation-triangle me-2"></i>Alunos com Baixo Engajamento
                                </h5>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Aluno</th>
                                            <th>Turmas</th>
                                            <th>Aulas Concluídas</th>
                                            <th>Dias Inativo</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach (array_slice($low_engagement_students, 0, 5) as $student): ?>
                                        <tr>
                                            <td>
                                                <div class="fw-bold"><?php echo htmlspecialchars($student['nome']); ?></div>
                                                <small class="text-muted"><?php echo htmlspecialchars($student['email']); ?></small>
                                            </td>
                                            <td>
                                                <span class="badge bg-info"><?php echo $student['turmas_matriculadas']; ?></span>
                                            </td>
                                            <td>
                                                <span class="badge bg-<?php echo $student['aulas_concluidas'] > 0 ? 'success' : 'danger'; ?>">
                                                    <?php echo $student['aulas_concluidas']; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-<?php echo $student['dias_sem_atividade'] > 30 ? 'danger' : 'warning'; ?>">
                                                    <?php echo $student['dias_sem_atividade']; ?> dias
                                                </span>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Botões de Exportação -->
    <div class="export-buttons">
        <button class="btn btn-success export-btn" onclick="exportToPDF()">
            <i class="fas fa-file-pdf me-2"></i>PDF
        </button>
        <button class="btn btn-primary export-btn" onclick="exportToExcel()">
            <i class="fas fa-file-excel me-2"></i>Excel
        </button>
        <button class="btn btn-info export-btn" onclick="exportToCSV()">
            <i class="fas fa-file-csv me-2"></i>CSV
        </button>
    </div>

<style>

        .bi-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
        }
        .metric-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            border: none;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
        }
        .metric-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.15);
        }
        .metric-value {
            font-size: 2.5rem;
            font-weight: 700;
            margin: 0.5rem 0;
        }
        .metric-label {
            color: #6c757d;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .metric-change {
            font-size: 0.8rem;
            font-weight: 600;
        }
        .metric-change.positive {
            color: #28a745;
        }
        .metric-change.negative {
            color: #dc3545;
        }
        .chart-container {
            position: relative;
            height: 400px;
            margin: 1rem 0;
        }
        .chart-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            border: none;
            margin-bottom: 2rem;
        }
        .filter-section {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        .table-modern {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .table-modern th {
            background: #f8f9fa;
            border: none;
            font-weight: 600;
            color: #495057;
            padding: 1rem;
        }
        .table-modern td {
            border: none;
            padding: 1rem;
            vertical-align: middle;
        }
        .table-modern tbody tr:hover {
            background: #f8f9fa;
        }
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .status-active { background: #d4edda; color: #155724; }
        .status-inactive { background: #fff3cd; color: #856404; }
        .status-abandoned { background: #f8d7da; color: #721c24; }
        .export-buttons {
            position: fixed;
            top: 50%;
            right: 2rem;
            transform: translateY(-50%);
            z-index: 1000;
        }
        .export-btn {
            display: block;
            margin-bottom: 0.5rem;
            border-radius: 50px;
            padding: 0.75rem 1rem;
            font-size: 0.9rem;
            font-weight: 600;
        }
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .trend-indicator {
            display: inline-flex;
            align-items: center;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .trend-up { color: #28a745; }
        .trend-down { color: #dc3545; }
        .trend-stable { color: #6c757d; }
    
</style>

<script>





        // Dados para os gráficos
        const enrollmentsData = <?php echo json_encode($enrollments_analysis); ?>;
        const retentionData = <?php echo json_encode($retention_analysis); ?>;
        const revenueData = <?php echo json_encode($revenue_analysis); ?>;
        const engagementData = <?php echo json_encode($engagement_analysis); ?>;

        // Gráfico de Matrículas
        const enrollmentsCtx = document.getElementById('enrollmentsChart').getContext('2d');
        new Chart(enrollmentsCtx, {
            type: 'line',
            data: {
                labels: enrollmentsData.map(item => {
                    const date = new Date(item.periodo + '-01');
                    return date.toLocaleDateString('pt-BR', { month: 'short', year: 'numeric' });
                }).reverse(),
                datasets: [{
                    label: 'Matrículas',
                    data: enrollmentsData.map(item => item.total_matriculas).reverse(),
                    borderColor: 'rgb(102, 126, 234)',
                    backgroundColor: 'rgba(102, 126, 234, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                }, {
                    label: 'Conclusões',
                    data: enrollmentsData.map(item => item.matriculas_concluidas).reverse(),
                    borderColor: 'rgb(40, 167, 69)',
                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Gráfico de Retenção
        const retentionCtx = document.getElementById('retentionChart').getContext('2d');
        new Chart(retentionCtx, {
            type: 'doughnut',
            data: {
                labels: retentionData.map(item => item.status_engajamento),
                datasets: [{
                    data: retentionData.map(item => item.total_alunos),
                    backgroundColor: [
                        '#28a745',
                        '#ffc107',
                        '#dc3545'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Gráfico de Receita
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        new Chart(revenueCtx, {
            type: 'bar',
            data: {
                labels: revenueData.map(item => {
                    const date = new Date(item.periodo + '-01');
                    return date.toLocaleDateString('pt-BR', { month: 'short', year: 'numeric' });
                }).reverse(),
                datasets: [{
                    label: 'Receita (R$)',
                    data: revenueData.map(item => item.receita_total).reverse(),
                    backgroundColor: 'rgba(220, 53, 69, 0.8)',
                    borderColor: 'rgb(220, 53, 69)',
                    borderWidth: 1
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
                        ticks: {
                            callback: function(value) {
                                return 'R$ ' + value.toLocaleString('pt-BR');
                            }
                        }
                    }
                }
            }
        });

        // Gráfico de Engajamento
        const engagementCtx = document.getElementById('engagementChart').getContext('2d');
        new Chart(engagementCtx, {
            type: 'area',
            data: {
                labels: engagementData.map(item => {
                    const date = new Date(item.periodo + '-01');
                    return date.toLocaleDateString('pt-BR', { month: 'short', year: 'numeric' });
                }).reverse(),
                datasets: [{
                    label: 'Alunos Ativos',
                    data: engagementData.map(item => item.alunos_ativos).reverse(),
                    backgroundColor: 'rgba(23, 162, 184, 0.3)',
                    borderColor: 'rgb(23, 162, 184)',
                    borderWidth: 2,
                    fill: true
                }, {
                    label: 'Aulas Concluídas',
                    data: engagementData.map(item => item.aulas_concluidas).reverse(),
                    backgroundColor: 'rgba(255, 193, 7, 0.3)',
                    borderColor: 'rgb(255, 193, 7)',
                    borderWidth: 2,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Funções de exportação
        function refreshData() {
            location.reload();
        }

        function exportReport() {
            // Implementar exportação completa
            alert('Funcionalidade de exportação será implementada em breve!');
        }

        function exportToPDF() {
            window.print();
        }

        function exportToExcel() {
            // Implementar exportação para Excel
            alert('Exportação para Excel será implementada em breve!');
        }

        function exportToCSV() {
            // Implementar exportação para CSV
            alert('Exportação para CSV será implementada em breve!');
        }

        // Animações dos cards
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.metric-card, .chart-card, .table-modern');
            cards.forEach((card, index) => {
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
    'title' => 'Dashboard BI',
    'current_page' => 'bi-dashboard',
    'user_type' => 'admin',
    'breadcrumbs' => [
        ['title' => 'Dashboard BI', 'url' => admin_url()]
    ]
]);
?>