<?php
// Arquivo atualizado automaticamente para o sistema de layout centralizado
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../classes/Certificate.php';
require_once __DIR__ . '/../classes/Progress.php';

require_once __DIR__ . '/../includes/layout.php';

// Verificar permissões
requireLogin();

// Configurar layout
Layout::setTitle('Meus Certificados');
Layout::setCurrentPage('certificados');
Layout::setUserType('student');
Layout::addBreadcrumb('Meus Certificados', student_url());

// Adicionar CSS externo


// Adicionar JS externo


// Conteúdo da página
ob_start();
?>
<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../classes/Certificate.php';
require_once __DIR__ . '/../classes/Progress.php';

// Verificar se está logado
requireLogin();

$database = new Database();
$db = $database->getConnection();
$certificate = new Certificate($db);
$progress = new Progress($db);

$user_id = $_SESSION['user_id'];
$message = '';
$message_type = '';

// Processar ações
if ($_POST) {
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'generate_certificate':
            $curso_id = $_POST['curso_id'] ?? null;
            $matricula_id = $_POST['matricula_id'] ?? null;
            
            if ($curso_id) {
                $result = $certificate->generate($user_id, $curso_id, $matricula_id);
                $message = $result['message'];
                $message_type = $result['success'] ? 'success' : 'danger';
            }
            break;
    }
}

// Obter certificados do aluno
$certificates = $certificate->getStudentCertificates($user_id);
$certificates_data = [];
while ($row = $certificates->fetch(PDO::FETCH_ASSOC)) {
    $certificates_data[] = $row;
}

// Obter cursos concluídos sem certificado
$completed_courses = $progress->getAllCoursesProgress($user_id);
$courses_without_certificate = [];
while ($row = $completed_courses->fetch(PDO::FETCH_ASSOC)) {
    if ($row['progresso_percentual'] >= 100) {
        // Verificar se já tem certificado
        $has_certificate = false;
        foreach ($certificates_data as $cert) {
            if ($cert['curso_id'] == $row['id']) {
                $has_certificate = true;
                break;
            }
        }
        
        if (!$has_certificate) {
            $courses_without_certificate[] = $row;
        }
    }
}
?>

<?php
$page_title = 'Meus Certificados - Plataforma EAD';
$current_page = 'certificados';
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
                            <h2>Meus Certificados</h2>
                            <p class="text-muted mb-0">Gerencie e baixe seus certificados de conclusão</p>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-outline-primary" onclick="validateCertificate()">
                                <i class="fas fa-search me-2"></i>Validar Certificado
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
                            <div class="certificate-card p-4 text-center">
                                <div class="achievement-icon mx-auto mb-3">
                                    <i class="fas fa-certificate"></i>
                                </div>
                                <h3 class="mb-1"><?php echo count($certificates_data); ?></h3>
                                <p class="text-muted mb-0">Certificados Emitidos</p>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="certificate-card p-4 text-center">
                                <div class="text-success mb-2">
                                    <i class="fas fa-check-circle fa-2x"></i>
                                </div>
                                <h3 class="mb-1"><?php echo count(array_filter($certificates_data, function($c) { return $c['status'] === 'emitido'; })); ?></h3>
                                <p class="text-muted mb-0">Certificados Válidos</p>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="certificate-card p-4 text-center">
                                <div class="text-warning mb-2">
                                    <i class="fas fa-clock fa-2x"></i>
                                </div>
                                <h3 class="mb-1"><?php echo count($courses_without_certificate); ?></h3>
                                <p class="text-muted mb-0">Cursos Concluídos</p>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="certificate-card p-4 text-center">
                                <div class="text-info mb-2">
                                    <i class="fas fa-download fa-2x"></i>
                                </div>
                                <h3 class="mb-1"><?php echo count(array_filter($certificates_data, function($c) { return $c['arquivo_pdf']; })); ?></h3>
                                <p class="text-muted mb-0">PDFs Disponíveis</p>
                            </div>
                        </div>
                    </div>

                    <!-- Tabs -->
                    <ul class="nav nav-tabs mb-4" id="certificatesTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="my-certificates-tab" data-bs-toggle="tab" data-bs-target="#my-certificates" type="button" role="tab">
                                <i class="fas fa-certificate me-2"></i>Meus Certificados
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="available-tab" data-bs-toggle="tab" data-bs-target="#available" type="button" role="tab">
                                <i class="fas fa-plus me-2"></i>Gerar Certificados
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content" id="certificatesTabsContent">
                        <!-- Meus Certificados -->
                        <div class="tab-pane fade show active" id="my-certificates" role="tabpanel">
                            <div class="p-4">
                                <?php if (empty($certificates_data)): ?>
                                    <div class="text-center py-5">
                                        <i class="fas fa-certificate fa-4x text-muted mb-4"></i>
                                        <h4 class="text-muted">Nenhum certificado encontrado</h4>
                                        <p class="text-muted">Complete cursos para gerar seus certificados.</p>
                                        <a href="#available" class="btn btn-primary" data-bs-toggle="tab">
                                            <i class="fas fa-plus me-2"></i>Ver Cursos Concluídos
                                        </a>
                                    </div>
                                <?php else: ?>
                                    <div class="row">
                                        <?php foreach ($certificates_data as $cert): ?>
                                        <div class="col-md-6 col-lg-4 mb-4">
                                            <div class="certificate-card h-100">
                                                <div class="certificate-header">
                                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                                        <h5 class="mb-0"><?php echo htmlspecialchars($cert['curso_titulo']); ?></h5>
                                                        <span class="status-badge status-<?php echo $cert['status']; ?>">
                                                            <?php echo ucfirst($cert['status']); ?>
                                                        </span>
                                                    </div>
                                                    <p class="mb-0">Número: <?php echo htmlspecialchars($cert['numero_certificado']); ?></p>
                                                </div>
                                                
                                                <div class="p-4">
                                                    <div class="mb-3">
                                                        <small class="text-muted d-block">
                                                            <i class="fas fa-calendar me-1"></i>
                                                            Emitido em: <?php echo date('d/m/Y', strtotime($cert['data_emissao'])); ?>
                                                        </small>
                                                        <small class="text-muted d-block">
                                                            <i class="fas fa-clock me-1"></i>
                                                            Válido até: <?php echo date('d/m/Y', strtotime($cert['data_validade'])); ?>
                                                        </small>
                                                        <small class="text-muted d-block">
                                                            <i class="fas fa-clock me-1"></i>
                                                            Carga horária: <?php echo $cert['carga_horaria']; ?> horas
                                                        </small>
                                                    </div>
                                                    
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <?php if ($cert['arquivo_pdf']): ?>
                                                        <a href="download-certificate.php?id=<?php echo $cert['id']; ?>" class="btn btn-primary btn-sm">
                                                            <i class="fas fa-download me-1"></i>Download PDF
                                                        </a>
                                                        <?php else: ?>
                                                        <span class="text-muted">PDF não disponível</span>
                                                        <?php endif; ?>
                                                        
                                                        <button class="btn btn-outline-info btn-sm" onclick="viewCertificate(<?php echo $cert['id']; ?>)">
                                                            <i class="fas fa-eye me-1"></i>Visualizar
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Gerar Certificados -->
                        <div class="tab-pane fade" id="available" role="tabpanel">
                            <div class="p-4">
                                <h4>Cursos Concluídos - Gerar Certificados</h4>
                                <p class="text-muted">Cursos que você concluiu e podem gerar certificados</p>
                                
                                <?php if (empty($courses_without_certificate)): ?>
                                    <div class="text-center py-5">
                                        <i class="fas fa-graduation-cap fa-4x text-muted mb-4"></i>
                                        <h4 class="text-muted">Nenhum curso concluído</h4>
                                        <p class="text-muted">Complete cursos para gerar certificados.</p>
                                        <a href="meus-cursos.php" class="btn btn-primary">
                                            <i class="fas fa-book me-2"></i>Ver Meus Cursos
                                        </a>
                                    </div>
                                <?php else: ?>
                                    <div class="row">
                                        <?php foreach ($courses_without_certificate as $course): ?>
                                        <div class="col-md-6 col-lg-4 mb-4">
                                            <div class="course-card p-4 h-100">
                                                <div class="d-flex justify-content-between align-items-start mb-3">
                                                    <h5 class="mb-0"><?php echo htmlspecialchars($course['titulo']); ?></h5>
                                                    <span class="badge bg-success">Concluído</span>
                                                </div>
                                                
                                                <p class="text-muted mb-3">
                                                    <?php echo htmlspecialchars(substr($course['descricao'], 0, 100)) . (strlen($course['descricao']) > 100 ? '...' : ''); ?>
                                                </p>
                                                
                                                <div class="mb-3">
                                                    <small class="text-muted d-block">
                                                        <i class="fas fa-clock me-1"></i>
                                                        Carga horária: <?php echo $course['carga_horaria']; ?> horas
                                                    </small>
                                                    <small class="text-muted d-block">
                                                        <i class="fas fa-chart-line me-1"></i>
                                                        Progresso: <?php echo number_format($course['progresso_percentual'], 1); ?>%
                                                    </small>
                                                </div>
                                                
                                                <form method="POST" class="d-grid">
                                                    <input type="hidden" name="action" value="generate_certificate">
                                                    <input type="hidden" name="curso_id" value="<?php echo $course['id']; ?>">
                                                    <input type="hidden" name="matricula_id" value="<?php echo $course['matricula_id']; ?>">
                                                    <button type="submit" class="btn btn-primary">
                                                        <i class="fas fa-certificate me-2"></i>Gerar Certificado
                                                    </button>
                                                </form>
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

    <!-- Certificate View Modal -->
    <div class="modal fade" id="certificateModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Visualizar Certificado</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="certificateContent">
                        <div class="text-center py-4">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Carregando...</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                    <button type="button" class="btn btn-primary" id="downloadBtn">
                        <i class="fas fa-download me-2"></i>Download PDF
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Validation Modal -->
    <div class="modal fade" id="validationModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Validar Certificado</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Número do Certificado</label>
                        <input type="text" class="form-control" id="certificateNumber" placeholder="Ex: CERT2024120001">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Código de Validação</label>
                        <input type="text" class="form-control" id="validationCode" placeholder="Código de validação">
                    </div>
                    <button type="button" class="btn btn-primary" onclick="validateCertificateCode()">
                        <i class="fas fa-search me-2"></i>Validar
                    </button>
                </div>
            </div>
        </div>
    </div>

    
    
<?php include '../templates/footer.php'; ?>



<script>

        function viewCertificate(certificateId) {
            document.getElementById('certificateContent').innerHTML = `
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Carregando...</span>
                    </div>
                </div>
            `;
            
            // Simular carregamento do certificado
            setTimeout(() => {
                document.getElementById('certificateContent').innerHTML = `
                    <div class="text-center">
                        <div class="certificate-preview" style="border: 3px solid #667eea; padding: 40px; background: #f8f9fa;">
                            <h3 style="color: #667eea;">CERTIFICADO DE CONCLUSÃO</h3>
                            <p>Plataforma EAD</p>
                            <p>Certificamos que</p>
                            <h4 style="color: #333; margin: 20px 0;">[Nome do Aluno]</h4>
                            <p>concluiu com êxito o curso</p>
                            <h5 style="color: #555;">[Nome do Curso]</h5>
                            <p>com carga horária de <strong>[X] horas</strong></p>
                            <div style="margin-top: 30px; font-size: 14px; color: #666;">
                                <p>Data de emissão: [DD/MM/AAAA]</p>
                                <p>Número do certificado: [CERT2024120001]</p>
                            </div>
                        </div>
                    </div>
                `;
            }, 1000);
            
            new bootstrap.Modal(document.getElementById('certificateModal')).show();
        }
        
        function validateCertificate() {
            new bootstrap.Modal(document.getElementById('validationModal')).show();
        }
        
        function validateCertificateCode() {
            const number = document.getElementById('certificateNumber').value;
            const code = document.getElementById('validationCode').value;
            
            if (!number || !code) {
                alert('Por favor, preencha todos os campos.');
                return;
            }
            
            // Simular validação
            alert('Funcionalidade de validação será implementada em breve!');
        }
    
</script>
<?php
$content = ob_get_clean();

// Renderizar layout
renderLayout($content, [
    'title' => 'Meus Certificados',
    'current_page' => 'certificados',
    'user_type' => 'student',
    'breadcrumbs' => [
        ['title' => 'Meus Certificados', 'url' => student_url()]
    ]
]);
?>