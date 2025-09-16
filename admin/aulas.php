<?php
// Arquivo atualizado automaticamente para o sistema de layout centralizado
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../config/database.php';
require_once '../classes/Lesson.php';
require_once '../classes/Course.php';

require_once __DIR__ . '/../includes/layout.php';

// Verificar permissões
// Sem verificação de permissão específica

// Configurar layout
Layout::setTitle('Gerenciar Aulas');
Layout::setCurrentPage('aulas');
Layout::setUserType('admin');
Layout::addBreadcrumb('Gerenciar Aulas', admin_url());

// Adicionar CSS externo


// Adicionar JS externo
foreach (['https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js', 'https://code.jquery.com/jquery-3.6.0.min.js', 'https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs5.min.js'] as $js) { Layout::addJS($js); }

// Conteúdo da página
ob_start();
?>
<?php
session_start();
require_once '../config/database.php';
require_once '../classes/Lesson.php';
require_once '../classes/Course.php';

// Verificar se está logado como admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

$database = new Database();
$db = $database->getConnection();
$lesson = new Lesson($db);
$course = new Course($db);

$message = '';
$error = '';

// Processar ações
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'create':
            $lesson->curso_id = $_POST['curso_id'];
            $lesson->titulo = $_POST['titulo'];
            $lesson->descricao = $_POST['descricao'];
            $lesson->conteudo = $_POST['conteudo'];
            $lesson->tipo_aula = $_POST['tipo_aula'];
            $lesson->ordem = $lesson->getNextOrder($lesson->curso_id);
            $lesson->status = 'rascunho';
            $lesson->ativo = true;
            
            if ($lesson->create()) {
                $message = 'Aula criada com sucesso!';
            } else {
                $error = 'Erro ao criar aula.';
            }
            break;
            
        case 'update':
            $lesson->id = $_POST['aula_id'];
            $lesson->titulo = $_POST['titulo'];
            $lesson->descricao = $_POST['descricao'];
            $lesson->conteudo = $_POST['conteudo'];
            $lesson->tipo_aula = $_POST['tipo_aula'];
            $lesson->status = $_POST['status'];
            
            if ($lesson->update()) {
                $message = 'Aula atualizada com sucesso!';
            } else {
                $error = 'Erro ao atualizar aula.';
            }
            break;
            
        case 'delete':
            $lesson->id = $_POST['aula_id'];
            if ($lesson->delete()) {
                $message = 'Aula excluída com sucesso!';
            } else {
                $error = 'Erro ao excluir aula.';
            }
            break;
            
        case 'publish':
            $lesson->id = $_POST['aula_id'];
            if ($lesson->publish()) {
                $message = 'Aula publicada com sucesso!';
            } else {
                $error = 'Erro ao publicar aula.';
            }
            break;
            
        case 'upload_video':
            if (isset($_FILES['video_file']) && $_FILES['video_file']['error'] == 0) {
                $result = $lesson->uploadVideo($_FILES['video_file']);
                if ($result['success']) {
                    $lesson->id = $_POST['aula_id'];
                    $lesson->video_arquivo = $result['filename'];
                    $lesson->video_duracao = $result['duracao'];
                    $lesson->update();
                    $message = 'Vídeo enviado com sucesso!';
                } else {
                    $error = $result['message'];
                }
            }
            break;
            
        case 'upload_material':
            if (isset($_FILES['material_file']) && $_FILES['material_file']['error'] == 0) {
                $result = $lesson->uploadMaterial($_FILES['material_file']);
                if ($result['success']) {
                    $lesson->id = $_POST['aula_id'];
                    $lesson->material_arquivo = $result['filename'];
                    $lesson->material_tipo = $result['tipo'];
                    $lesson->material_tamanho = $result['tamanho'];
                    $lesson->update();
                    $message = 'Material enviado com sucesso!';
                } else {
                    $error = $result['message'];
                }
            }
            break;
    }
}

// Obter cursos para o select
$courses = $course->read();
$selected_course_id = $_GET['curso_id'] ?? '';

// Obter aulas do curso selecionado
$lessons = null;
if ($selected_course_id) {
    $lessons = $lesson->readByCourse($selected_course_id);
}

// Obter dados da aula para edição
$edit_lesson = null;
if (isset($_GET['edit'])) {
    $lesson->id = $_GET['edit'];
    if ($lesson->readOne()) {
        $edit_lesson = $lesson;
    }
}
?>

<?php
$page_title = 'Gerenciar Aulas - Plataforma EAD';
$current_page = 'aulas';
include '../templates/header.php';
?>

    <div class="container-fluid">
        <div class="row">
            <?php include '../templates/admin_sidebar.php'; ?>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
                <div class="main-content p-4" style="background: #f8f9fa; min-height: 100vh;">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col">
                <h2><i class="fas fa-play-circle me-2"></i>Gerenciar Aulas</h2>
                <p class="text-muted">Crie e gerencie as aulas dos seus cursos</p>
            </div>
            <div class="col-auto">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createLessonModal">
                    <i class="fas fa-plus me-1"></i>
                    Nova Aula
                </button>
            </div>
        </div>

        <!-- Alertas -->
        <?php if ($message): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Filtro de Curso -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-6">
                        <label for="curso_id" class="form-label">Selecionar Curso</label>
                        <select class="form-select" id="curso_id" name="curso_id" onchange="this.form.submit()">
                            <option value="">Selecione um curso...</option>
                            <?php while ($row = $courses->fetch(PDO::FETCH_ASSOC)): ?>
                                <option value="<?php echo $row['id']; ?>" <?php echo $selected_course_id == $row['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($row['titulo']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </form>
            </div>
        </div>

        <!-- Lista de Aulas -->
        <?php if ($selected_course_id && $lessons): ?>
            <div class="row">
                <?php while ($aula = $lessons->fetch(PDO::FETCH_ASSOC)): ?>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card lesson-card h-100">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <span class="badge bg-<?php echo $aula['status'] == 'publicado' ? 'success' : ($aula['status'] == 'rascunho' ? 'warning' : 'secondary'); ?> status-badge">
                                    <?php echo ucfirst($aula['status']); ?>
                                </span>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="#" onclick="editLesson(<?php echo $aula['id']; ?>)">
                                            <i class="fas fa-edit me-2"></i>Editar
                                        </a></li>
                                        <li><a class="dropdown-item" href="#" onclick="uploadVideo(<?php echo $aula['id']; ?>)">
                                            <i class="fas fa-video me-2"></i>Upload Vídeo
                                        </a></li>
                                        <li><a class="dropdown-item" href="#" onclick="uploadMaterial(<?php echo $aula['id']; ?>)">
                                            <i class="fas fa-file me-2"></i>Upload Material
                                        </a></li>
                                        <?php if ($aula['status'] == 'rascunho'): ?>
                                            <li><a class="dropdown-item" href="#" onclick="publishLesson(<?php echo $aula['id']; ?>)">
                                                <i class="fas fa-eye me-2"></i>Publicar
                                            </a></li>
                                        <?php endif; ?>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item text-danger" href="#" onclick="deleteLesson(<?php echo $aula['id']; ?>)">
                                            <i class="fas fa-trash me-2"></i>Excluir
                                        </a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($aula['titulo']); ?></h5>
                                <p class="card-text text-muted small">
                                    <?php echo htmlspecialchars(substr($aula['descricao'], 0, 100)) . '...'; ?>
                                </p>
                                
                                <?php if ($aula['video_arquivo']): ?>
                                    <div class="video-preview mb-3">
                                        <i class="fas fa-play-circle fa-3x text-primary"></i>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">
                                        <i class="fas fa-sort-numeric-up me-1"></i>
                                        Ordem: <?php echo $aula['ordem']; ?>
                                    </small>
                                    <small class="text-muted">
                                        <i class="fas fa-eye me-1"></i>
                                        <?php echo $aula['visualizacoes']; ?> visualizações
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php elseif ($selected_course_id): ?>
            <div class="text-center py-5">
                <i class="fas fa-play-circle fa-3x text-muted mb-3"></i>
                <h4 class="text-muted">Nenhuma aula encontrada</h4>
                <p class="text-muted">Este curso ainda não possui aulas. Crie a primeira aula!</p>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-book fa-3x text-muted mb-3"></i>
                <h4 class="text-muted">Selecione um curso</h4>
                <p class="text-muted">Escolha um curso para visualizar e gerenciar suas aulas</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Modal Criar/Editar Aula -->
    <div class="modal fade" id="createLessonModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="POST" id="lessonForm">
                    <input type="hidden" name="action" value="create">
                    <input type="hidden" name="aula_id" id="aula_id">
                    
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTitle">Nova Aula</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="curso_id" class="form-label">Curso *</label>
                                <select class="form-select" id="curso_id" name="curso_id" required>
                                    <option value="">Selecione um curso...</option>
                                    <?php 
                                    $courses->execute();
                                    while ($row = $courses->fetch(PDO::FETCH_ASSOC)): 
                                    ?>
                                        <option value="<?php echo $row['id']; ?>">
                                            <?php echo htmlspecialchars($row['titulo']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="tipo_aula" class="form-label">Tipo de Aula *</label>
                                <select class="form-select" id="tipo_aula" name="tipo_aula" required>
                                    <option value="video">Vídeo</option>
                                    <option value="texto">Texto</option>
                                    <option value="apresentacao">Apresentação</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="titulo" class="form-label">Título *</label>
                            <input type="text" class="form-control" id="titulo" name="titulo" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="descricao" class="form-label">Descrição</label>
                            <textarea class="form-control" id="descricao" name="descricao" rows="3"></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="conteudo" class="form-label">Conteúdo</label>
                            <textarea class="form-control" id="conteudo" name="conteudo" rows="10"></textarea>
                        </div>
                        
                        <div class="mb-3" id="statusField" style="display: none;">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="rascunho">Rascunho</option>
                                <option value="publicado">Publicado</option>
                                <option value="arquivado">Arquivado</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Salvar Aula</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Upload Vídeo -->
    <div class="modal fade" id="uploadVideoModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="upload_video">
                    <input type="hidden" name="aula_id" id="video_aula_id">
                    
                    <div class="modal-header">
                        <h5 class="modal-title">Upload de Vídeo</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="video_file" class="form-label">Arquivo de Vídeo</label>
                            <input type="file" class="form-control" id="video_file" name="video_file" accept="video/*" required>
                            <div class="form-text">Formatos aceitos: MP4, AVI, MOV, WMV, WEBM (máximo 500MB)</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Enviar Vídeo</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Upload Material -->
    <div class="modal fade" id="uploadMaterialModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="upload_material">
                    <input type="hidden" name="aula_id" id="material_aula_id">
                    
                    <div class="modal-header">
                        <h5 class="modal-title">Upload de Material</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="material_file" class="form-label">Arquivo de Material</label>
                            <input type="file" class="form-control" id="material_file" name="material_file" required>
                            <div class="form-text">Formatos aceitos: PDF, DOC, DOCX, PPT, PPTX, TXT, ZIP, RAR (máximo 50MB)</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Enviar Material</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    
    
    
    
                </div>
            </div>
        </div>
    </div>
<?php include '../templates/footer.php'; ?>



<script>




        // Inicializar editor WYSIWYG
        $(document).ready(function() {
            $('#conteudo').summernote({
                height: 300,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'underline', 'clear']],
                    ['fontname', ['fontname']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['table', ['table']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ]
            });
        });

        // Funções para gerenciar aulas
        function editLesson(aulaId) {
            // Implementar busca e preenchimento dos dados da aula
            $('#modalTitle').text('Editar Aula');
            $('#lessonForm input[name="action"]').val('update');
            $('#lessonForm input[name="aula_id"]').val(aulaId);
            $('#statusField').show();
            $('#createLessonModal').modal('show');
        }

        function uploadVideo(aulaId) {
            $('#video_aula_id').val(aulaId);
            $('#uploadVideoModal').modal('show');
        }

        function uploadMaterial(aulaId) {
            $('#material_aula_id').val(aulaId);
            $('#uploadMaterialModal').modal('show');
        }

        function publishLesson(aulaId) {
            if (confirm('Deseja publicar esta aula?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="action" value="publish">
                    <input type="hidden" name="aula_id" value="${aulaId}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }

        function deleteLesson(aulaId) {
            if (confirm('Deseja excluir esta aula? Esta ação não pode ser desfeita.')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="aula_id" value="${aulaId}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }

        // Resetar modal ao fechar
        $('#createLessonModal').on('hidden.bs.modal', function() {
            $('#lessonForm')[0].reset();
            $('#modalTitle').text('Nova Aula');
            $('#lessonForm input[name="action"]').val('create');
            $('#statusField').hide();
            $('#conteudo').summernote('reset');
        });
    
</script>
<?php
$content = ob_get_clean();

// Renderizar layout
renderLayout($content, [
    'title' => 'Gerenciar Aulas',
    'current_page' => 'aulas',
    'user_type' => 'admin',
    'breadcrumbs' => [
        ['title' => 'Gerenciar Aulas', 'url' => admin_url()]
    ]
]);
?>