<?php
// Arquivo atualizado automaticamente para o sistema de layout centralizado
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/export-functions.php';

require_once __DIR__ . '/../includes/layout.php';

// Verificar permissões
requireAdmin();

// Configurar layout
Layout::setTitle('Relatórios');
Layout::setCurrentPage('relatorios');
Layout::setUserType('admin');
Layout::addBreadcrumb('Relatórios', admin_url());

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
                <a class="nav-link active" href="relatorios.php">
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
            <!-- Header -->
            <div class="report-header">
                <div class="container-fluid">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h1 class="mb-2">
                                <i class="fas fa-file-chart-line me-3"></i>Relatórios Avançados
                            </h1>
                            <p class="mb-0 opacity-75">Análise detalhada e exportação de dados da plataforma</p>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="d-flex justify-content-end gap-2">
                                <button class="btn btn-light" onclick="refreshReport()">
                                    <i class="fas fa-sync-alt me-2"></i>Atualizar
                                </button>
                                <button class="btn btn-outline-light" onclick="scheduleReport()">
                                    <i class="fas fa-clock me-2"></i>Agendar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container-fluid">
                <!-- Filtros -->
                <div class="filter-card">
                    <h5 class="mb-3">
                        <i class="fas fa-filter me-2"></i>Filtros de Relatório
                    </h5>
                    <form method="GET" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Tipo de Relatório</label>
                            <select class="form-select" name="report_type" onchange="this.form.submit()">
                                <option value="enrollments" <?php echo $report_type == 'enrollments' ? 'selected' : ''; ?>>Matrículas</option>
                                <option value="students" <?php echo $report_type == 'students' ? 'selected' : ''; ?>>Alunos</option>
                                <option value="courses" <?php echo $report_type == 'courses' ? 'selected' : ''; ?>>Cursos</option>
                                <option value="progress" <?php echo $report_type == 'progress' ? 'selected' : ''; ?>>Progresso</option>
                                <option value="revenue" <?php echo $report_type == 'revenue' ? 'selected' : ''; ?>>Receita</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Data Inicial</label>
                            <input type="date" class="form-control" name="start_date" value="<?php echo $start_date; ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Data Final</label>
                            <input type="date" class="form-control" name="end_date" value="<?php echo $end_date; ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Curso</label>
                            <select class="form-select" name="course_id">
                                <option value="">Todos</option>
                                <?php foreach ($courses_list as $course): ?>
                                <option value="<?php echo $course['id']; ?>" <?php echo $course_id == $course['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($course['titulo']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Aluno</label>
                            <select class="form-select" name="student_id">
                                <option value="">Todos</option>
                                <?php foreach ($students_list as $student): ?>
                                <option value="<?php echo $student['id']; ?>" <?php echo $student_id == $student['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($student['nome']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">&nbsp;</label>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Resumo do Relatório -->
                <div class="report-summary">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="summary-item">
                                <div class="summary-value"><?php echo count($report_data); ?></div>
                                <div class="summary-label">Total de Registros</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="summary-item">
                                <div class="summary-value">
                                    <?php 
                                    if ($report_type === 'revenue') {
                                        echo 'R$ ' . number_format(array_sum(array_column($report_data, 'receita_total')), 2, ',', '.');
                                    } else {
                                        echo count(array_unique(array_column($report_data, 'aluno')));
                                    }
                                    ?>
                                </div>
                                <div class="summary-label">
                                    <?php echo $report_type === 'revenue' ? 'Receita Total' : 'Alunos Únicos'; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="summary-item">
                                <div class="summary-value">
                                    <?php 
                                    if ($report_type === 'courses') {
                                        echo number_format(array_sum(array_column($report_data, 'total_matriculas')));
                                    } else {
                                        echo count(array_unique(array_column($report_data, 'curso')));
                                    }
                                    ?>
                                </div>
                                <div class="summary-label">
                                    <?php echo $report_type === 'courses' ? 'Total Matrículas' : 'Cursos Únicos'; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="summary-item">
                                <div class="summary-value">
                                    <?php 
                                    if ($report_type === 'progress') {
                                        $completed = count(array_filter($report_data, function($item) {
                                            return $item['status_progresso'] === 'Concluído';
                                        }));
                                        echo $completed;
                                    } else {
                                        echo count(array_filter($report_data, function($item) {
                                            return isset($item['status']) && $item['status'] === 'concluida';
                                        }));
                                    }
                                    ?>
                                </div>
                                <div class="summary-label">
                                    <?php echo $report_type === 'progress' ? 'Concluídos' : 'Conclusões'; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabela de Dados -->
                <div class="report-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">
                            <i class="fas fa-table me-2"></i>
                            <?php 
                            $titles = [
                                'enrollments' => 'Relatório de Matrículas',
                                'students' => 'Relatório de Alunos',
                                'courses' => 'Relatório de Cursos',
                                'progress' => 'Relatório de Progresso',
                                'revenue' => 'Relatório de Receita'
                            ];
                            echo $titles[$report_type];
                            ?>
                        </h5>
                        <div class="btn-group">
                            <a href="?<?php echo http_build_query(array_merge($_GET, ['export' => 'csv'])); ?>" class="btn btn-success btn-sm">
                                <i class="fas fa-file-csv me-1"></i>CSV
                            </a>
                            <a href="?<?php echo http_build_query(array_merge($_GET, ['export' => 'excel'])); ?>" class="btn btn-info btn-sm">
                                <i class="fas fa-file-excel me-1"></i>Excel
                            </a>
                            <a href="?<?php echo http_build_query(array_merge($_GET, ['export' => 'pdf'])); ?>" class="btn btn-primary btn-sm">
                                <i class="fas fa-file-pdf me-1"></i>PDF
                            </a>
                        </div>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-modern">
                            <thead>
                                <tr>
                                    <?php if (!empty($report_data)): ?>
                                        <?php foreach (array_keys($report_data[0]) as $header): ?>
                                            <th><?php echo ucfirst(str_replace('_', ' ', $header)); ?></th>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($report_data)): ?>
                                    <tr>
                                        <td colspan="100%" class="text-center py-4">
                                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                            <p class="text-muted">Nenhum dado encontrado para os filtros selecionados</p>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($report_data as $row): ?>
                                        <tr>
                                            <?php foreach ($row as $key => $value): ?>
                                                <td>
                                                    <?php if ($key === 'status'): ?>
                                                        <span class="status-badge status-<?php echo str_replace(' ', '-', strtolower($value)); ?>">
                                                            <?php echo ucfirst($value); ?>
                                                        </span>
                                                    <?php elseif ($key === 'status_progresso'): ?>
                                                        <span class="status-badge status-<?php echo str_replace(' ', '-', strtolower($value)); ?>">
                                                            <?php echo $value; ?>
                                                        </span>
                                                    <?php elseif ($key === 'preco' || $key === 'receita_total' || $key === 'receita_gerada'): ?>
                                                        R$ <?php echo number_format($value, 2, ',', '.'); ?>
                                                    <?php elseif ($key === 'percentual_conclusao'): ?>
                                                        <span class="badge bg-<?php echo $value >= 80 ? 'success' : ($value >= 50 ? 'warning' : 'danger'); ?>">
                                                            <?php echo $value; ?>%
                                                        </span>
                                                    <?php elseif ($key === 'data_matricula' || $key === 'data_conclusao' || $key === 'data_criacao' || $key === 'ultima_atividade'): ?>
                                                        <?php echo $value ? date('d/m/Y H:i', strtotime($value)) : '-'; ?>
                                                    <?php else: ?>
                                                        <?php echo htmlspecialchars($value); ?>
                                                    <?php endif; ?>
                                                </td>
                                            <?php endforeach; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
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

        .report-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
        }
        .filter-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        .report-card {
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
        .status-ativa { background: #d4edda; color: #155724; }
        .status-concluida { background: #d1ecf1; color: #0c5460; }
        .status-cancelada { background: #f8d7da; color: #721c24; }
        .status-concluido { background: #d4edda; color: #155724; }
        .status-em-andamento { background: #fff3cd; color: #856404; }
        .status-nao-iniciado { background: #f8d7da; color: #721c24; }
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
        .report-summary {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }
        .summary-item {
            text-align: center;
            padding: 1rem;
        }
        .summary-value {
            font-size: 2rem;
            font-weight: 700;
            color: #495057;
        }
        .summary-label {
            color: #6c757d;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
    
</style>

<script>



        function refreshReport() {
            location.reload();
        }

        function scheduleReport() {
            alert('Sistema de agendamento será implementado em breve!');
        }

        function exportToPDF() {
            window.print();
        }

        function exportToExcel() {
            alert('Exportação para Excel será implementada em breve!');
        }

        function exportToCSV() {
            // Redirecionar para exportação CSV
            const url = new URL(window.location);
            url.searchParams.set('export', 'csv');
            window.location.href = url.toString();
        }

        // Animações
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.filter-card, .report-card, .report-summary');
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
    'title' => 'Relatórios',
    'current_page' => 'relatorios',
    'user_type' => 'admin',
    'breadcrumbs' => [
        ['title' => 'Relatórios', 'url' => admin_url()]
    ]
]);
?>