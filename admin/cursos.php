<?php
// Arquivo atualizado automaticamente para o sistema de layout centralizado
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../classes/Course.php';

require_once __DIR__ . '/../includes/layout.php';

// Verificar permissões
requireAdmin();

// Configurar layout
Layout::setTitle('Gerenciar Cursos');
Layout::setCurrentPage('cursos');
Layout::setUserType('admin');
Layout::addBreadcrumb('Gerenciar Cursos', admin_url());

// Adicionar CSS externo


// Adicionar JS externo
foreach (['https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js'] as $js) { Layout::addJS($js); }

// Conteúdo da página
ob_start();
?>
<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../classes/Course.php';

// Verificar se é admin
requireAdmin();

$database = new Database();
$db = $database->getConnection();
$course = new Course($db);

$message = '';
$message_type = '';

// Processar formulário
if ($_POST) {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create':
                $course->titulo = $_POST['titulo'];
                $course->descricao = $_POST['descricao'];
                $course->carga_horaria = $_POST['carga_horaria'];
                $course->preco = $_POST['preco'];
                $course->categoria_id = $_POST['categoria_id'] ?? null;
                $course->tags = $_POST['tags'] ?? null;
                $course->conteudo_completo = $_POST['conteudo_completo'] ?? null;
                $course->requisitos = $_POST['requisitos'] ?? null;
                $course->objetivos = $_POST['objetivos'] ?? null;
                $course->nivel = $_POST['nivel'] ?? 'iniciante';
                $course->duracao_estimada = $_POST['duracao_estimada'] ?? null;
                $course->certificado = isset($_POST['certificado']) ? 1 : 0;
                
                // Upload de imagem
                if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === 0) {
                    $upload_result = $course->uploadImagem($_FILES['imagem']);
                    if ($upload_result['success']) {
                        $course->imagem = $upload_result['filename'];
                    } else {
                        $message = $upload_result['message'];
                        $message_type = 'danger';
                        break;
                    }
                }
                
                if ($course->create()) {
                    $message = 'Curso criado com sucesso!';
                    $message_type = 'success';
                } else {
                    $message = 'Erro ao criar curso!';
                    $message_type = 'danger';
                }
                break;
                
            case 'update':
                $course->id = $_POST['id'];
                $course->titulo = $_POST['titulo'];
                $course->descricao = $_POST['descricao'];
                $course->carga_horaria = $_POST['carga_horaria'];
                $course->preco = $_POST['preco'];
                $course->ativo = $_POST['ativo'];
                $course->categoria_id = $_POST['categoria_id'] ?? null;
                $course->tags = $_POST['tags'] ?? null;
                $course->conteudo_completo = $_POST['conteudo_completo'] ?? null;
                $course->requisitos = $_POST['requisitos'] ?? null;
                $course->objetivos = $_POST['objetivos'] ?? null;
                $course->nivel = $_POST['nivel'] ?? 'iniciante';
                $course->duracao_estimada = $_POST['duracao_estimada'] ?? null;
                $course->certificado = isset($_POST['certificado']) ? 1 : 0;
                
                // Upload de nova imagem
                if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === 0) {
                    $upload_result = $course->uploadImagem($_FILES['imagem']);
                    if ($upload_result['success']) {
                        // Deletar imagem antiga se existir
                        $old_course = new Course($db);
                        $old_course->id = $course->id;
                        if ($old_course->readOne()) {
                            if ($old_course->imagem) {
                                $course->deleteImagem($old_course->imagem);
                            }
                        }
                        $course->imagem = $upload_result['filename'];
                    } else {
                        $message = $upload_result['message'];
                        $message_type = 'danger';
                        break;
                    }
                }
                
                if ($course->update()) {
                    $message = 'Curso atualizado com sucesso!';
                    $message_type = 'success';
                } else {
                    $message = 'Erro ao atualizar curso!';
                    $message_type = 'danger';
                }
                break;
                
            case 'delete':
                $course->id = $_POST['id'];
                // Deletar imagem se existir
                if ($course->readOne() && $course->imagem) {
                    $course->deleteImagem($course->imagem);
                }
                if ($course->delete()) {
                    $message = 'Curso excluído com sucesso!';
                    $message_type = 'success';
                } else {
                    $message = 'Erro ao excluir curso!';
                    $message_type = 'danger';
                }
                break;
        }
    }
}

// Filtros e busca
$search = $_GET['search'] ?? '';
$categoria_filter = $_GET['categoria'] ?? '';
$nivel_filter = $_GET['nivel'] ?? '';
$status_filter = $_GET['status'] ?? '';
$sort_by = $_GET['sort'] ?? 'data_criacao';
$sort_order = $_GET['order'] ?? 'DESC';
$page = (int)($_GET['page'] ?? 1);
$per_page = 12;
$offset = ($page - 1) * $per_page;

// Construir query com filtros
$where_conditions = [];
$params = [];

if (!empty($search)) {
    $where_conditions[] = "(c.titulo LIKE :search OR c.descricao LIKE :search)";
    $params[':search'] = "%$search%";
}

if (!empty($categoria_filter)) {
    $where_conditions[] = "c.categoria_id = :categoria";
    $params[':categoria'] = $categoria_filter;
}

if (!empty($nivel_filter)) {
    $where_conditions[] = "c.nivel = :nivel";
    $params[':nivel'] = $nivel_filter;
}

if ($status_filter !== '') {
    $where_conditions[] = "c.ativo = :status";
    $params[':status'] = (int)$status_filter;
}

$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

// Contar total de registros
$count_sql = "SELECT COUNT(*) as total FROM cursos c $where_clause";
$count_stmt = $db->prepare($count_sql);
foreach ($params as $key => $value) {
    $count_stmt->bindValue($key, $value);
}
$count_stmt->execute();
$total_records = $count_stmt->fetch(PDO::FETCH_ASSOC)['total'];
$total_pages = ceil($total_records / $per_page);

// Buscar cursos com filtros e paginação
$sql = "SELECT c.*, cat.nome as categoria_nome, cat.cor as categoria_cor, cat.icone as categoria_icone
        FROM cursos c
        LEFT JOIN categorias cat ON c.categoria_id = cat.id
        $where_clause
        ORDER BY c.$sort_by $sort_order 
        LIMIT :limit OFFSET :offset";
$stmt = $db->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value);
}
$stmt->bindValue(':limit', $per_page, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();

$courses_data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Buscar categorias e tags
$categorias = $course->getCategorias()->fetchAll(PDO::FETCH_ASSOC);
$tags = $course->getTags()->fetchAll(PDO::FETCH_ASSOC);

// Estatísticas
$stats = [
    'total' => $db->query("SELECT COUNT(*) FROM cursos")->fetchColumn(),
    'ativos' => $db->query("SELECT COUNT(*) FROM cursos WHERE ativo = 1")->fetchColumn(),
    'inativos' => $db->query("SELECT COUNT(*) FROM cursos WHERE ativo = 0")->fetchColumn(),
    'com_imagem' => $db->query("SELECT COUNT(*) FROM cursos WHERE imagem IS NOT NULL")->fetchColumn(),
    'com_categoria' => $db->query("SELECT COUNT(*) FROM cursos WHERE categoria_id IS NOT NULL")->fetchColumn(),
    'total_visualizacoes' => $db->query("SELECT SUM(visualizacoes) FROM cursos")->fetchColumn() ?: 0
];
?>

<?php
$page_title = 'Gerenciar Cursos - Plataforma EAD';
$current_page = 'cursos';
include '../templates/header.php';
?>
    <div class="container-fluid">
        <div class="row">
            <?php include '../templates/admin_sidebar.php'; ?>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
                <div class="main-content p-4">
                    <!-- Header -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h2>Gerenciar Cursos</h2>
                            <p class="text-muted mb-0">Crie e gerencie os cursos da plataforma</p>
                        </div>
                        <div>
                            <button class="btn btn-outline-primary me-2" data-bs-toggle="modal" data-bs-target="#previewModal">
                                <i class="fas fa-eye me-1"></i>Preview
                            </button>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#courseModal">
                                <i class="fas fa-plus me-2"></i>Novo Curso
                            </button>
                        </div>
                    </div>

                    <!-- Estatísticas -->
                    <div class="row mb-4">
                        <div class="col-md-2 mb-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body text-center">
                                    <h4 class="mb-1"><?php echo $stats['total']; ?></h4>
                                    <small>Total</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 mb-3">
                            <div class="card bg-success text-white">
                                <div class="card-body text-center">
                                    <h4 class="mb-1"><?php echo $stats['ativos']; ?></h4>
                                    <small>Ativos</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 mb-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body text-center">
                                    <h4 class="mb-1"><?php echo $stats['com_imagem']; ?></h4>
                                    <small>Com Imagem</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 mb-3">
                            <div class="card bg-info text-white">
                                <div class="card-body text-center">
                                    <h4 class="mb-1"><?php echo $stats['com_categoria']; ?></h4>
                                    <small>Categorizados</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 mb-3">
                            <div class="card bg-secondary text-white">
                                <div class="card-body text-center">
                                    <h4 class="mb-1"><?php echo $stats['total_visualizacoes']; ?></h4>
                                    <small>Visualizações</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 mb-3">
                            <div class="card bg-danger text-white">
                                <div class="card-body text-center">
                                    <h4 class="mb-1"><?php echo $stats['inativos']; ?></h4>
                                    <small>Inativos</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Filtros -->
                    <div class="table-card mb-4">
                        <div class="card-body">
                            <form method="GET" class="row g-3">
                                <div class="col-md-3">
                                    <label for="search" class="form-label">Buscar</label>
                                    <input type="text" class="form-control" id="search" name="search" 
                                           value="<?php echo htmlspecialchars($search); ?>" 
                                           placeholder="Título ou descrição...">
                                </div>
                                <div class="col-md-2">
                                    <label for="categoria" class="form-label">Categoria</label>
                                    <select class="form-select" id="categoria" name="categoria">
                                        <option value="">Todas</option>
                                        <?php foreach ($categorias as $categoria): ?>
                                        <option value="<?php echo $categoria['id']; ?>" 
                                                <?php echo $categoria_filter == $categoria['id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($categoria['nome']); ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label for="nivel" class="form-label">Nível</label>
                                    <select class="form-select" id="nivel" name="nivel">
                                        <option value="">Todos</option>
                                        <option value="iniciante" <?php echo $nivel_filter === 'iniciante' ? 'selected' : ''; ?>>Iniciante</option>
                                        <option value="intermediario" <?php echo $nivel_filter === 'intermediario' ? 'selected' : ''; ?>>Intermediário</option>
                                        <option value="avancado" <?php echo $nivel_filter === 'avancado' ? 'selected' : ''; ?>>Avançado</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select" id="status" name="status">
                                        <option value="">Todos</option>
                                        <option value="1" <?php echo $status_filter === '1' ? 'selected' : ''; ?>>Ativo</option>
                                        <option value="0" <?php echo $status_filter === '0' ? 'selected' : ''; ?>>Inativo</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label for="sort" class="form-label">Ordenar</label>
                                    <select class="form-select" id="sort" name="sort">
                                        <option value="data_criacao" <?php echo $sort_by === 'data_criacao' ? 'selected' : ''; ?>>Data Criação</option>
                                        <option value="titulo" <?php echo $sort_by === 'titulo' ? 'selected' : ''; ?>>Título</option>
                                        <option value="preco" <?php echo $sort_by === 'preco' ? 'selected' : ''; ?>>Preço</option>
                                        <option value="visualizacoes" <?php echo $sort_by === 'visualizacoes' ? 'selected' : ''; ?>>Visualizações</option>
                                    </select>
                                </div>
                                <div class="col-md-1">
                                    <label for="order" class="form-label">Ordem</label>
                                    <select class="form-select" id="order" name="order">
                                        <option value="DESC" <?php echo $sort_order === 'DESC' ? 'selected' : ''; ?>>↓</option>
                                        <option value="ASC" <?php echo $sort_order === 'ASC' ? 'selected' : ''; ?>>↑</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary me-2">
                                        <i class="fas fa-search me-1"></i>Filtrar
                                    </button>
                                    <a href="cursos.php" class="btn btn-outline-secondary">
                                        <i class="fas fa-times me-1"></i>Limpar
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Messages -->
                    <?php if ($message): ?>
                        <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
                            <i class="fas fa-<?php echo $message_type === 'success' ? 'check-circle' : 'exclamation-triangle'; ?> me-2"></i>
                            <?php echo $message; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Courses Table -->
                    <div class="table-card">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>ID</th>
                                            <th>Título</th>
                                            <th>Descrição</th>
                                            <th>Carga Horária</th>
                                            <th>Preço</th>
                                            <th>Status</th>
                                            <th>Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($courses_data)): ?>
                                            <tr>
                                                <td colspan="7" class="text-center py-4">
                                                    <i class="fas fa-book fa-3x text-muted mb-3"></i>
                                                    <p class="text-muted">Nenhum curso cadastrado</p>
                                                </td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($courses_data as $course): ?>
                                            <tr>
                                                <td><?php echo $course['id']; ?></td>
                                                <td>
                                                    <strong><?php echo htmlspecialchars($course['titulo']); ?></strong>
                                                </td>
                                                <td>
                                                    <?php echo htmlspecialchars(substr($course['descricao'], 0, 50)) . '...'; ?>
                                                </td>
                                                <td><?php echo $course['carga_horaria']; ?>h</td>
                                                <td>R$ <?php echo number_format($course['preco'], 2, ',', '.'); ?></td>
                                                <td>
                                                    <span class="badge bg-<?php echo $course['ativo'] ? 'success' : 'secondary'; ?>">
                                                        <?php echo $course['ativo'] ? 'Ativo' : 'Inativo'; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-primary me-1" 
                                                            onclick="editCourse(<?php echo htmlspecialchars(json_encode($course)); ?>)">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-danger" 
                                                            onclick="deleteCourse(<?php echo $course['id']; ?>, '<?php echo htmlspecialchars($course['titulo']); ?>')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </td>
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
        </div>
    </div>

    <!-- Course Modal -->
    <div class="modal fade" id="courseModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="courseModalTitle">Novo Curso</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" id="courseForm">
                    <div class="modal-body">
                        <input type="hidden" name="action" id="courseAction" value="create">
                        <input type="hidden" name="id" id="courseId">
                        
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label for="titulo" class="form-label">Título do Curso</label>
                                <input type="text" class="form-control" id="titulo" name="titulo" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="carga_horaria" class="form-label">Carga Horária (horas)</label>
                                <input type="number" class="form-control" id="carga_horaria" name="carga_horaria" min="1" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label for="preco" class="form-label">Preço (R$)</label>
                                <input type="number" class="form-control" id="preco" name="preco" step="0.01" min="0" required>
                            </div>
                            <div class="col-md-4 mb-3" id="statusField" style="display: none;">
                                <label for="ativo" class="form-label">Status</label>
                                <select class="form-select" id="ativo" name="ativo">
                                    <option value="1">Ativo</option>
                                    <option value="0">Inativo</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="descricao" class="form-label">Descrição</label>
                            <textarea class="form-control" id="descricao" name="descricao" rows="4" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Salvar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirmar Exclusão</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Tem certeza que deseja excluir o curso <strong id="deleteCourseName"></strong>?</p>
                    <p class="text-danger"><small>Esta ação não pode ser desfeita!</small></p>
                </div>
                <form method="POST" id="deleteForm">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" id="deleteCourseId">
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-2"></i>Excluir
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    
    
<?php include '../templates/footer.php'; ?>



<script>


        function editCourse(course) {
            document.getElementById('courseModalTitle').textContent = 'Editar Curso';
            document.getElementById('courseAction').value = 'update';
            document.getElementById('courseId').value = course.id;
            document.getElementById('titulo').value = course.titulo;
            document.getElementById('descricao').value = course.descricao;
            document.getElementById('carga_horaria').value = course.carga_horaria;
            document.getElementById('preco').value = course.preco;
            document.getElementById('ativo').value = course.ativo;
            document.getElementById('statusField').style.display = 'block';
            
            new bootstrap.Modal(document.getElementById('courseModal')).show();
        }
        
        function deleteCourse(id, name) {
            document.getElementById('deleteCourseId').value = id;
            document.getElementById('deleteCourseName').textContent = name;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        }
        
        // Reset form when creating new course
        document.getElementById('courseModal').addEventListener('hidden.bs.modal', function() {
            document.getElementById('courseForm').reset();
            document.getElementById('courseModalTitle').textContent = 'Novo Curso';
            document.getElementById('courseAction').value = 'create';
            document.getElementById('statusField').style.display = 'none';
        });
    
</script>
<?php
$content = ob_get_clean();

// Renderizar layout
renderLayout($content, [
    'title' => 'Gerenciar Cursos',
    'current_page' => 'cursos',
    'user_type' => 'admin',
    'breadcrumbs' => [
        ['title' => 'Gerenciar Cursos', 'url' => admin_url()]
    ]
]);
?>