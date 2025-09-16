<?php
// Arquivo atualizado automaticamente para o sistema de layout centralizado
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../classes/User.php';

require_once __DIR__ . '/../includes/layout.php';

// Verificar permissões
requireAdmin();

// Configurar layout
Layout::setTitle('Gerenciar Alunos');
Layout::setCurrentPage('alunos');
Layout::setUserType('admin');
Layout::addBreadcrumb('Gerenciar Alunos', admin_url());

// Adicionar CSS externo


// Adicionar JS externo


// Conteúdo da página
ob_start();
?>
<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../classes/User.php';

// Verificar se é admin
requireAdmin();

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

$message = '';
$message_type = '';

// Processar formulário
if ($_POST) {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create':
                $user->nome = $_POST['nome'];
                $user->email = $_POST['email'];
                $user->senha = $_POST['senha'];
                $user->tipo = 'aluno';
                
                if ($user->create()) {
                    $message = 'Aluno criado com sucesso!';
                    $message_type = 'success';
                } else {
                    $message = 'Erro ao criar aluno!';
                    $message_type = 'danger';
                }
                break;
                
            case 'update':
                $user->id = $_POST['id'];
                $user->nome = $_POST['nome'];
                $user->email = $_POST['email'];
                $user->tipo = $_POST['tipo'];
                $user->ativo = $_POST['ativo'];
                
                if ($_POST['senha']) {
                    $user->senha = $_POST['senha'];
                }
                
                if ($user->update()) {
                    $message = 'Usuário atualizado com sucesso!';
                    $message_type = 'success';
                } else {
                    $message = 'Erro ao atualizar usuário!';
                    $message_type = 'danger';
                }
                break;
                
            case 'delete':
                $user->id = $_POST['id'];
                if ($user->delete()) {
                    $message = 'Usuário excluído com sucesso!';
                    $message_type = 'success';
                } else {
                    $message = 'Erro ao excluir usuário!';
                    $message_type = 'danger';
                }
                break;
                
            case 'toggle_status':
                $user->id = $_POST['id'];
                $user->ativo = $_POST['ativo'];
                if ($user->update()) {
                    $message = 'Status do usuário atualizado com sucesso!';
                    $message_type = 'success';
                } else {
                    $message = 'Erro ao atualizar status!';
                    $message_type = 'danger';
                }
                break;
        }
    }
}

// Filtros e busca
$search = $_GET['search'] ?? '';
$tipo_filter = $_GET['tipo'] ?? '';
$status_filter = $_GET['status'] ?? '';
$sort_by = $_GET['sort'] ?? 'data_criacao';
$sort_order = $_GET['order'] ?? 'DESC';
$page = (int)($_GET['page'] ?? 1);
$per_page = 10;
$offset = ($page - 1) * $per_page;

// Construir query com filtros
$where_conditions = [];
$params = [];

if (!empty($search)) {
    $where_conditions[] = "(nome LIKE :search OR email LIKE :search)";
    $params[':search'] = "%$search%";
}

if (!empty($tipo_filter)) {
    $where_conditions[] = "tipo = :tipo";
    $params[':tipo'] = $tipo_filter;
}

if ($status_filter !== '') {
    $where_conditions[] = "ativo = :status";
    $params[':status'] = (int)$status_filter;
}

$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

// Contar total de registros
$count_sql = "SELECT COUNT(*) as total FROM usuarios $where_clause";
$count_stmt = $db->prepare($count_sql);
foreach ($params as $key => $value) {
    $count_stmt->bindValue($key, $value);
}
$count_stmt->execute();
$total_records = $count_stmt->fetch(PDO::FETCH_ASSOC)['total'];
$total_pages = ceil($total_records / $per_page);

// Buscar usuários com filtros e paginação
$sql = "SELECT * FROM usuarios $where_clause ORDER BY $sort_by $sort_order LIMIT :limit OFFSET :offset";
$stmt = $db->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value);
}
$stmt->bindValue(':limit', $per_page, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();

$users_data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Estatísticas para o dashboard
$stats = [
    'total' => $db->query("SELECT COUNT(*) FROM usuarios")->fetchColumn(),
    'alunos' => $db->query("SELECT COUNT(*) FROM usuarios WHERE tipo = 'aluno'")->fetchColumn(),
    'admins' => $db->query("SELECT COUNT(*) FROM usuarios WHERE tipo = 'admin'")->fetchColumn(),
    'ativos' => $db->query("SELECT COUNT(*) FROM usuarios WHERE ativo = 1")->fetchColumn(),
    'inativos' => $db->query("SELECT COUNT(*) FROM usuarios WHERE ativo = 0")->fetchColumn(),
    'novos_hoje' => $db->query("SELECT COUNT(*) FROM usuarios WHERE DATE(data_criacao) = CURDATE()")->fetchColumn(),
    'novos_semana' => $db->query("SELECT COUNT(*) FROM usuarios WHERE data_criacao >= DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetchColumn()
];
?>

<?php
$page_title = 'Gerenciar Alunos - Plataforma EAD';
$current_page = 'alunos';
include '../templates/header.php';
?>

    <div class="container-fluid">
        <div class="row">
            <?php include '../templates/admin_sidebar.php'; ?>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
                <div class="main-content p-4">
                    <!-- Header -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h2>Gerenciar Usuários</h2>
                            <p class="text-muted mb-0">Gerencie os usuários da plataforma</p>
                        </div>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#userModal">
                            <i class="fas fa-plus me-2"></i>Novo Usuário
                        </button>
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
                            <div class="card bg-info text-white">
                                <div class="card-body text-center">
                                    <h4 class="mb-1"><?php echo $stats['alunos']; ?></h4>
                                    <small>Alunos</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 mb-3">
                            <div class="card bg-danger text-white">
                                <div class="card-body text-center">
                                    <h4 class="mb-1"><?php echo $stats['admins']; ?></h4>
                                    <small>Admins</small>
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
                                    <h4 class="mb-1"><?php echo $stats['novos_hoje']; ?></h4>
                                    <small>Hoje</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 mb-3">
                            <div class="card bg-secondary text-white">
                                <div class="card-body text-center">
                                    <h4 class="mb-1"><?php echo $stats['novos_semana']; ?></h4>
                                    <small>Esta Semana</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Filtros -->
                    <div class="table-card mb-4">
                        <div class="card-body">
                            <form method="GET" class="row g-3">
                                <div class="col-md-4">
                                    <label for="search" class="form-label">Buscar</label>
                                    <input type="text" class="form-control" id="search" name="search" 
                                           value="<?php echo htmlspecialchars($search); ?>" 
                                           placeholder="Nome ou email...">
                                </div>
                                <div class="col-md-2">
                                    <label for="tipo" class="form-label">Tipo</label>
                                    <select class="form-select" id="tipo" name="tipo">
                                        <option value="">Todos</option>
                                        <option value="aluno" <?php echo $tipo_filter === 'aluno' ? 'selected' : ''; ?>>Aluno</option>
                                        <option value="admin" <?php echo $tipo_filter === 'admin' ? 'selected' : ''; ?>>Admin</option>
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
                                        <option value="nome" <?php echo $sort_by === 'nome' ? 'selected' : ''; ?>>Nome</option>
                                        <option value="email" <?php echo $sort_by === 'email' ? 'selected' : ''; ?>>Email</option>
                                        <option value="tipo" <?php echo $sort_by === 'tipo' ? 'selected' : ''; ?>>Tipo</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label for="order" class="form-label">Ordem</label>
                                    <select class="form-select" id="order" name="order">
                                        <option value="DESC" <?php echo $sort_order === 'DESC' ? 'selected' : ''; ?>>Decrescente</option>
                                        <option value="ASC" <?php echo $sort_order === 'ASC' ? 'selected' : ''; ?>>Crescente</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary me-2">
                                        <i class="fas fa-search me-1"></i>Filtrar
                                    </button>
                                    <a href="alunos.php" class="btn btn-outline-secondary">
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

                    <!-- Users Table -->
                    <div class="table-card">
                        <div class="card-header bg-transparent border-0 p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">
                                    <i class="fas fa-users me-2"></i>Usuários
                                    <span class="badge bg-primary ms-2"><?php echo $total_records; ?></span>
                                </h5>
                                <small class="text-muted">
                                    Página <?php echo $page; ?> de <?php echo $total_pages; ?>
                                </small>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>
                                                <a href="?<?php echo http_build_query(array_merge($_GET, ['sort' => 'id', 'order' => $sort_by === 'id' && $sort_order === 'ASC' ? 'DESC' : 'ASC'])); ?>" 
                                                   class="text-decoration-none text-dark">
                                                    ID <i class="fas fa-sort"></i>
                                                </a>
                                            </th>
                                            <th>
                                                <a href="?<?php echo http_build_query(array_merge($_GET, ['sort' => 'nome', 'order' => $sort_by === 'nome' && $sort_order === 'ASC' ? 'DESC' : 'ASC'])); ?>" 
                                                   class="text-decoration-none text-dark">
                                                    Nome <i class="fas fa-sort"></i>
                                                </a>
                                            </th>
                                            <th>
                                                <a href="?<?php echo http_build_query(array_merge($_GET, ['sort' => 'email', 'order' => $sort_by === 'email' && $sort_order === 'ASC' ? 'DESC' : 'ASC'])); ?>" 
                                                   class="text-decoration-none text-dark">
                                                    Email <i class="fas fa-sort"></i>
                                                </a>
                                            </th>
                                            <th>
                                                <a href="?<?php echo http_build_query(array_merge($_GET, ['sort' => 'tipo', 'order' => $sort_by === 'tipo' && $sort_order === 'ASC' ? 'DESC' : 'ASC'])); ?>" 
                                                   class="text-decoration-none text-dark">
                                                    Tipo <i class="fas fa-sort"></i>
                                                </a>
                                            </th>
                                            <th>Status</th>
                                            <th>
                                                <a href="?<?php echo http_build_query(array_merge($_GET, ['sort' => 'data_criacao', 'order' => $sort_by === 'data_criacao' && $sort_order === 'ASC' ? 'DESC' : 'ASC'])); ?>" 
                                                   class="text-decoration-none text-dark">
                                                    Data Criação <i class="fas fa-sort"></i>
                                                </a>
                                            </th>
                                            <th>Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($users_data)): ?>
                                            <tr>
                                                <td colspan="7" class="text-center py-4">
                                                    <i class="fas fa-user-graduate fa-3x text-muted mb-3"></i>
                                                    <p class="text-muted">Nenhum usuário encontrado</p>
                                                </td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($users_data as $user): ?>
                                            <tr>
                                                <td><?php echo $user['id']; ?></td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                                            <?php echo strtoupper(substr($user['nome'], 0, 1)); ?>
                                                        </div>
                                                        <div>
                                                            <strong><?php echo htmlspecialchars($user['nome']); ?></strong>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                                <td>
                                                    <span class="badge bg-<?php echo $user['tipo'] === 'admin' ? 'danger' : 'info'; ?>">
                                                        <i class="fas fa-<?php echo $user['tipo'] === 'admin' ? 'crown' : 'user-graduate'; ?> me-1"></i>
                                                        <?php echo ucfirst($user['tipo']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" 
                                                               <?php echo $user['ativo'] ? 'checked' : ''; ?>
                                                               onchange="toggleStatus(<?php echo $user['id']; ?>, this.checked)">
                                                    </div>
                                                </td>
                                                <td>
                                                    <small class="text-muted">
                                                        <?php echo date('d/m/Y H:i', strtotime($user['data_criacao'])); ?>
                                                    </small>
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <button class="btn btn-sm btn-outline-primary" 
                                                                onclick="editUser(<?php echo htmlspecialchars(json_encode($user)); ?>)"
                                                                title="Editar">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                        <button class="btn btn-sm btn-outline-info" 
                                                                onclick="viewUser(<?php echo $user['id']; ?>)"
                                                                title="Ver Detalhes">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                        <button class="btn btn-sm btn-outline-danger" 
                                                                onclick="deleteUser(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['nome']); ?>')"
                                                                title="Excluir">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Paginação -->
                    <?php if ($total_pages > 1): ?>
                    <nav aria-label="Paginação de usuários" class="mt-4">
                        <ul class="pagination justify-content-center">
                            <!-- Primeira página -->
                            <?php if ($page > 1): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => 1])); ?>">
                                        <i class="fas fa-angle-double-left"></i>
                                    </a>
                                </li>
                            <?php endif; ?>

                            <!-- Página anterior -->
                            <?php if ($page > 1): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page - 1])); ?>">
                                        <i class="fas fa-angle-left"></i>
                                    </a>
                                </li>
                            <?php endif; ?>

                            <!-- Páginas -->
                            <?php
                            $start_page = max(1, $page - 2);
                            $end_page = min($total_pages, $page + 2);
                            
                            for ($i = $start_page; $i <= $end_page; $i++):
                            ?>
                                <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                                    <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>">
                                        <?php echo $i; ?>
                                    </a>
                                </li>
                            <?php endfor; ?>

                            <!-- Próxima página -->
                            <?php if ($page < $total_pages): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page + 1])); ?>">
                                        <i class="fas fa-angle-right"></i>
                                    </a>
                                </li>
                            <?php endif; ?>

                            <!-- Última página -->
                            <?php if ($page < $total_pages): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $total_pages])); ?>">
                                        <i class="fas fa-angle-double-right"></i>
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- User Modal -->
    <div class="modal fade" id="userModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="userModalTitle">Novo Usuário</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" id="userForm">
                    <div class="modal-body">
                        <input type="hidden" name="action" id="userAction" value="create">
                        <input type="hidden" name="id" id="userId">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nome" class="form-label">Nome Completo</label>
                                <input type="text" class="form-control" id="nome" name="nome" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="senha" class="form-label">Senha</label>
                                <input type="password" class="form-control" id="senha" name="senha" 
                                       <?php echo !isset($_POST['action']) || $_POST['action'] !== 'update' ? 'required' : ''; ?>>
                                <?php if (isset($_POST['action']) && $_POST['action'] === 'update'): ?>
                                    <small class="text-muted">Deixe em branco para manter a senha atual</small>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-6 mb-3" id="tipoField" style="display: none;">
                                <label for="tipo" class="form-label">Tipo de Usuário</label>
                                <select class="form-select" id="tipo" name="tipo">
                                    <option value="aluno">Aluno</option>
                                    <option value="admin">Administrador</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3" id="statusField" style="display: none;">
                            <label for="ativo" class="form-label">Status</label>
                            <select class="form-select" id="ativo" name="ativo">
                                <option value="1">Ativo</option>
                                <option value="0">Inativo</option>
                            </select>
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
                    <p>Tem certeza que deseja excluir o usuário <strong id="deleteUserName"></strong>?</p>
                    <p class="text-danger"><small>Esta ação não pode ser desfeita!</small></p>
                </div>
                <form method="POST" id="deleteForm">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" id="deleteUserId">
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

        function editUser(user) {
            document.getElementById('userModalTitle').textContent = 'Editar Usuário';
            document.getElementById('userAction').value = 'update';
            document.getElementById('userId').value = user.id;
            document.getElementById('nome').value = user.nome;
            document.getElementById('email').value = user.email;
            document.getElementById('tipo').value = user.tipo;
            document.getElementById('ativo').value = user.ativo;
            document.getElementById('tipoField').style.display = 'block';
            document.getElementById('statusField').style.display = 'block';
            document.getElementById('senha').required = false;
            
            new bootstrap.Modal(document.getElementById('userModal')).show();
        }
        
        function viewUser(id) {
            // Implementar visualização de detalhes do usuário
            alert('Funcionalidade de visualização será implementada em breve!');
        }
        
        function deleteUser(id, name) {
            document.getElementById('deleteUserId').value = id;
            document.getElementById('deleteUserName').textContent = name;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        }
        
        function toggleStatus(id, status) {
            if (confirm('Tem certeza que deseja alterar o status deste usuário?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="action" value="toggle_status">
                    <input type="hidden" name="id" value="${id}">
                    <input type="hidden" name="ativo" value="${status ? 1 : 0}">
                `;
                document.body.appendChild(form);
                form.submit();
            } else {
                // Reverter o estado do switch
                event.target.checked = !status;
            }
        }
        
        // Reset form when creating new user
        document.getElementById('userModal').addEventListener('hidden.bs.modal', function() {
            document.getElementById('userForm').reset();
            document.getElementById('userModalTitle').textContent = 'Novo Usuário';
            document.getElementById('userAction').value = 'create';
            document.getElementById('tipoField').style.display = 'none';
            document.getElementById('statusField').style.display = 'none';
            document.getElementById('senha').required = true;
        });
        
        // Auto-submit form on filter change
        document.getElementById('tipo').addEventListener('change', function() {
            this.form.submit();
        });
        
        document.getElementById('status').addEventListener('change', function() {
            this.form.submit();
        });
        
        document.getElementById('sort').addEventListener('change', function() {
            this.form.submit();
        });
        
        document.getElementById('order').addEventListener('change', function() {
            this.form.submit();
        });
        
        // Search with Enter key
        document.getElementById('search').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                this.form.submit();
            }
        });
    
</script>
<?php
$content = ob_get_clean();

// Renderizar layout
renderLayout($content, [
    'title' => 'Gerenciar Alunos',
    'current_page' => 'alunos',
    'user_type' => 'admin',
    'breadcrumbs' => [
        ['title' => 'Gerenciar Alunos', 'url' => admin_url()]
    ]
]);
?>