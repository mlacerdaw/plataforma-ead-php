<?php
// Arquivo atualizado automaticamente para o sistema de layout centralizado
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../classes/Classroom.php';
require_once __DIR__ . '/../classes/Course.php';

require_once __DIR__ . '/../includes/layout.php';

// Verificar permissões
requireAdmin();

// Configurar layout
Layout::setTitle('Gerenciar Turmas');
Layout::setCurrentPage('turmas');
Layout::setUserType('admin');
Layout::addBreadcrumb('Gerenciar Turmas', admin_url());

// Adicionar CSS externo


// Adicionar JS externo
foreach (['https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js'] as $js) { Layout::addJS($js); }

// Conteúdo da página
ob_start();
?>
<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../classes/Classroom.php';
require_once __DIR__ . '/../classes/Course.php';

// Verificar se é admin
requireAdmin();

$database = new Database();
$db = $database->getConnection();
$classroom = new Classroom($db);
$course = new Course($db);

$message = '';
$message_type = '';

// Processar formulário
if ($_POST) {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create':
                $classroom->curso_id = $_POST['curso_id'];
                $classroom->nome = $_POST['nome'];
                $classroom->data_inicio = $_POST['data_inicio'];
                $classroom->data_fim = $_POST['data_fim'];
                $classroom->max_alunos = $_POST['max_alunos'];
                
                if ($classroom->create()) {
                    $message = 'Turma criada com sucesso!';
                    $message_type = 'success';
                } else {
                    $message = 'Erro ao criar turma!';
                    $message_type = 'danger';
                }
                break;
                
            case 'update':
                $classroom->id = $_POST['id'];
                $classroom->curso_id = $_POST['curso_id'];
                $classroom->nome = $_POST['nome'];
                $classroom->data_inicio = $_POST['data_inicio'];
                $classroom->data_fim = $_POST['data_fim'];
                $classroom->max_alunos = $_POST['max_alunos'];
                $classroom->ativo = $_POST['ativo'];
                
                if ($classroom->update()) {
                    $message = 'Turma atualizada com sucesso!';
                    $message_type = 'success';
                } else {
                    $message = 'Erro ao atualizar turma!';
                    $message_type = 'danger';
                }
                break;
                
            case 'delete':
                $classroom->id = $_POST['id'];
                if ($classroom->delete()) {
                    $message = 'Turma excluída com sucesso!';
                    $message_type = 'success';
                } else {
                    $message = 'Erro ao excluir turma!';
                    $message_type = 'danger';
                }
                break;
        }
    }
}

// Listar turmas
$classrooms = $classroom->read();
$classrooms_data = [];
while ($row = $classrooms->fetch(PDO::FETCH_ASSOC)) {
    $classrooms_data[] = $row;
}

// Listar cursos para o select
$courses = $course->read();
$courses_data = [];
while ($row = $courses->fetch(PDO::FETCH_ASSOC)) {
    $courses_data[] = $row;
}
?>

<?php
$page_title = 'Gerenciar Turmas - Plataforma EAD';
$current_page = 'turmas';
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
                            <h2>Gerenciar Turmas</h2>
                            <p class="text-muted mb-0">Crie e gerencie as turmas dos cursos</p>
                        </div>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#classroomModal">
                            <i class="fas fa-plus me-2"></i>Nova Turma
                        </button>
                    </div>

                    <!-- Messages -->
                    <?php if ($message): ?>
                        <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
                            <i class="fas fa-<?php echo $message_type === 'success' ? 'check-circle' : 'exclamation-triangle'; ?> me-2"></i>
                            <?php echo $message; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Classrooms Table -->
                    <div class="table-card">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>ID</th>
                                            <th>Nome da Turma</th>
                                            <th>Curso</th>
                                            <th>Data Início</th>
                                            <th>Data Fim</th>
                                            <th>Alunos</th>
                                            <th>Status</th>
                                            <th>Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($classrooms_data)): ?>
                                            <tr>
                                                <td colspan="8" class="text-center py-4">
                                                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                                    <p class="text-muted">Nenhuma turma cadastrada</p>
                                                </td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($classrooms_data as $classroom): ?>
                                            <tr>
                                                <td><?php echo $classroom['id']; ?></td>
                                                <td>
                                                    <strong><?php echo htmlspecialchars($classroom['nome']); ?></strong>
                                                </td>
                                                <td><?php echo htmlspecialchars($classroom['curso_titulo']); ?></td>
                                                <td><?php echo date('d/m/Y', strtotime($classroom['data_inicio'])); ?></td>
                                                <td><?php echo date('d/m/Y', strtotime($classroom['data_fim'])); ?></td>
                                                <td>
                                                    <?php 
                                                    $classroom_obj = new Classroom($db);
                                                    $classroom_obj->id = $classroom['id'];
                                                    $total_alunos = $classroom_obj->countStudents();
                                                    echo $total_alunos . '/' . $classroom['max_alunos'];
                                                    ?>
                                                </td>
                                                <td>
                                                    <span class="badge bg-<?php echo $classroom['ativo'] ? 'success' : 'secondary'; ?>">
                                                        <?php echo $classroom['ativo'] ? 'Ativa' : 'Inativa'; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-primary me-1" 
                                                            onclick="editClassroom(<?php echo htmlspecialchars(json_encode($classroom)); ?>)">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-info me-1" 
                                                            onclick="viewStudents(<?php echo $classroom['id']; ?>, '<?php echo htmlspecialchars($classroom['nome']); ?>')">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-danger" 
                                                            onclick="deleteClassroom(<?php echo $classroom['id']; ?>, '<?php echo htmlspecialchars($classroom['nome']); ?>')">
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

    <!-- Classroom Modal -->
    <div class="modal fade" id="classroomModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="classroomModalTitle">Nova Turma</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" id="classroomForm">
                    <div class="modal-body">
                        <input type="hidden" name="action" id="classroomAction" value="create">
                        <input type="hidden" name="id" id="classroomId">
                        
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label for="nome" class="form-label">Nome da Turma</label>
                                <input type="text" class="form-control" id="nome" name="nome" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="max_alunos" class="form-label">Máximo de Alunos</label>
                                <input type="number" class="form-control" id="max_alunos" name="max_alunos" min="1" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="curso_id" class="form-label">Curso</label>
                            <select class="form-select" id="curso_id" name="curso_id" required>
                                <option value="">Selecione um curso</option>
                                <?php foreach ($courses_data as $course): ?>
                                    <option value="<?php echo $course['id']; ?>">
                                        <?php echo htmlspecialchars($course['titulo']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="data_inicio" class="form-label">Data de Início</label>
                                <input type="date" class="form-control" id="data_inicio" name="data_inicio" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="data_fim" class="form-label">Data de Fim</label>
                                <input type="date" class="form-control" id="data_fim" name="data_fim" required>
                            </div>
                        </div>
                        
                        <div class="mb-3" id="statusField" style="display: none;">
                            <label for="ativo" class="form-label">Status</label>
                            <select class="form-select" id="ativo" name="ativo">
                                <option value="1">Ativa</option>
                                <option value="0">Inativa</option>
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

    <!-- Students Modal -->
    <div class="modal fade" id="studentsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Alunos da Turma: <span id="studentsClassName"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="studentsList">
                        <div class="text-center py-4">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Carregando...</span>
                            </div>
                        </div>
                    </div>
                </div>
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
                    <p>Tem certeza que deseja excluir a turma <strong id="deleteClassName"></strong>?</p>
                    <p class="text-danger"><small>Esta ação não pode ser desfeita!</small></p>
                </div>
                <form method="POST" id="deleteForm">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" id="deleteClassId">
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


        function editClassroom(classroom) {
            document.getElementById('classroomModalTitle').textContent = 'Editar Turma';
            document.getElementById('classroomAction').value = 'update';
            document.getElementById('classroomId').value = classroom.id;
            document.getElementById('nome').value = classroom.nome;
            document.getElementById('curso_id').value = classroom.curso_id;
            document.getElementById('data_inicio').value = classroom.data_inicio;
            document.getElementById('data_fim').value = classroom.data_fim;
            document.getElementById('max_alunos').value = classroom.max_alunos;
            document.getElementById('ativo').value = classroom.ativo;
            document.getElementById('statusField').style.display = 'block';
            
            new bootstrap.Modal(document.getElementById('classroomModal')).show();
        }
        
        function viewStudents(id, name) {
            document.getElementById('studentsClassName').textContent = name;
            document.getElementById('studentsList').innerHTML = `
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Carregando...</span>
                    </div>
                </div>
            `;
            
            // Simular carregamento de alunos
            setTimeout(() => {
                document.getElementById('studentsList').innerHTML = `
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Funcionalidade de visualização de alunos será implementada em breve.
                    </div>
                `;
            }, 1000);
            
            new bootstrap.Modal(document.getElementById('studentsModal')).show();
        }
        
        function deleteClassroom(id, name) {
            document.getElementById('deleteClassId').value = id;
            document.getElementById('deleteClassName').textContent = name;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        }
        
        // Reset form when creating new classroom
        document.getElementById('classroomModal').addEventListener('hidden.bs.modal', function() {
            document.getElementById('classroomForm').reset();
            document.getElementById('classroomModalTitle').textContent = 'Nova Turma';
            document.getElementById('classroomAction').value = 'create';
            document.getElementById('statusField').style.display = 'none';
        });
    
</script>
<?php
$content = ob_get_clean();

// Renderizar layout
renderLayout($content, [
    'title' => 'Gerenciar Turmas',
    'current_page' => 'turmas',
    'user_type' => 'admin',
    'breadcrumbs' => [
        ['title' => 'Gerenciar Turmas', 'url' => admin_url()]
    ]
]);
?>