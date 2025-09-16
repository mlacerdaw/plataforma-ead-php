<?php
// Arquivo atualizado automaticamente para o sistema de layout centralizado
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../classes/Quiz.php';
require_once __DIR__ . '/../classes/Course.php';

require_once __DIR__ . '/../includes/layout.php';

// Verificar permissões
requireLogin();

// Configurar layout
Layout::setTitle('Gerenciar Quizzes');
Layout::setCurrentPage('quizzes');
Layout::setUserType('admin');
Layout::addBreadcrumb('Gerenciar Quizzes', admin_url());

// Adicionar CSS externo


// Adicionar JS externo


// Conteúdo da página
ob_start();
?>
<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../classes/Quiz.php';
require_once __DIR__ . '/../classes/Course.php';

// Verificar se está logado como admin
requireLogin();
if ($_SESSION['user_type'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

$database = new Database();
$db = $database->getConnection();
$quiz = new Quiz($db);
$course = new Course($db);

$message = '';
$message_type = '';

// Processar ações
if ($_POST) {
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'create_quiz':
            $quiz->titulo = $_POST['titulo'] ?? '';
            $quiz->descricao = $_POST['descricao'] ?? '';
            $quiz->curso_id = $_POST['curso_id'] ?? null;
            $quiz->tipo = $_POST['tipo'] ?? 'avaliacao';
            $quiz->tempo_limite = $_POST['tempo_limite'] ?: null;
            $quiz->tentativas_maximas = $_POST['tentativas_maximas'] ?? 1;
            $quiz->nota_minima = $_POST['nota_minima'] ?? 70;
            $quiz->peso = $_POST['peso'] ?? 1;
            $quiz->ordem = $_POST['ordem'] ?? 0;
            $quiz->instrucoes = $_POST['instrucoes'] ?? null;
            $quiz->data_inicio = $_POST['data_inicio'] ?: null;
            $quiz->data_fim = $_POST['data_fim'] ?: null;
            $quiz->permitir_revisao = isset($_POST['permitir_revisao']);
            $quiz->mostrar_respostas = isset($_POST['mostrar_respostas']);
            $quiz->aleatorizar_questoes = isset($_POST['aleatorizar_questoes']);
            $quiz->aleatorizar_alternativas = isset($_POST['aleatorizar_alternativas']);
            
            if ($quiz->create()) {
                $message = 'Quiz criado com sucesso!';
                $message_type = 'success';
            } else {
                $message = 'Erro ao criar quiz.';
                $message_type = 'danger';
            }
            break;
            
        case 'update_quiz':
            $quiz->id = $_POST['quiz_id'] ?? null;
            $quiz->titulo = $_POST['titulo'] ?? '';
            $quiz->descricao = $_POST['descricao'] ?? '';
            $quiz->curso_id = $_POST['curso_id'] ?? null;
            $quiz->tipo = $_POST['tipo'] ?? 'avaliacao';
            $quiz->tempo_limite = $_POST['tempo_limite'] ?: null;
            $quiz->tentativas_maximas = $_POST['tentativas_maximas'] ?? 1;
            $quiz->nota_minima = $_POST['nota_minima'] ?? 70;
            $quiz->peso = $_POST['peso'] ?? 1;
            $quiz->ordem = $_POST['ordem'] ?? 0;
            $quiz->instrucoes = $_POST['instrucoes'] ?? null;
            $quiz->data_inicio = $_POST['data_inicio'] ?: null;
            $quiz->data_fim = $_POST['data_fim'] ?: null;
            $quiz->permitir_revisao = isset($_POST['permitir_revisao']);
            $quiz->mostrar_respostas = isset($_POST['mostrar_respostas']);
            $quiz->aleatorizar_questoes = isset($_POST['aleatorizar_questoes']);
            $quiz->aleatorizar_alternativas = isset($_POST['aleatorizar_alternativas']);
            
            if ($quiz->update()) {
                $message = 'Quiz atualizado com sucesso!';
                $message_type = 'success';
            } else {
                $message = 'Erro ao atualizar quiz.';
                $message_type = 'danger';
            }
            break;
            
        case 'delete_quiz':
            $quiz->id = $_POST['quiz_id'] ?? null;
            if ($quiz->delete()) {
                $message = 'Quiz excluído com sucesso!';
                $message_type = 'success';
            } else {
                $message = 'Erro ao excluir quiz.';
                $message_type = 'danger';
            }
            break;
    }
}

// Listar quizzes
$quizzes = $quiz->read();
$quizzes_data = [];
while ($row = $quizzes->fetch(PDO::FETCH_ASSOC)) {
    $quizzes_data[] = $row;
}

// Listar cursos para o formulário
$courses = $course->read();
$courses_data = [];
while ($row = $courses->fetch(PDO::FETCH_ASSOC)) {
    if ($row['ativo']) {
        $courses_data[] = $row;
    }
}
?>

<?php
$page_title = 'Gerenciar Quizzes - Plataforma EAD';
$current_page = 'quizzes';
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
                            <h2>Gerenciar Quizzes</h2>
                            <p class="text-muted mb-0">Crie e gerencie avaliações e exercícios</p>
                        </div>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#quizModal">
                            <i class="fas fa-plus me-2"></i>Novo Quiz
                        </button>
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
                                    <i class="fas fa-question-circle fa-2x"></i>
                                </div>
                                <h3 class="mb-1"><?php echo count($quizzes_data); ?></h3>
                                <p class="text-muted mb-0">Total de Quizzes</p>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="stats-card p-4 text-center">
                                <div class="text-success mb-2">
                                    <i class="fas fa-check-circle fa-2x"></i>
                                </div>
                                <h3 class="mb-1"><?php echo count(array_filter($quizzes_data, function($q) { return $q['ativo']; })); ?></h3>
                                <p class="text-muted mb-0">Quizzes Ativos</p>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="stats-card p-4 text-center">
                                <div class="text-warning mb-2">
                                    <i class="fas fa-clock fa-2x"></i>
                                </div>
                                <h3 class="mb-1"><?php echo count(array_filter($quizzes_data, function($q) { return $q['tipo'] === 'avaliacao'; })); ?></h3>
                                <p class="text-muted mb-0">Avaliações</p>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="stats-card p-4 text-center">
                                <div class="text-info mb-2">
                                    <i class="fas fa-dumbbell fa-2x"></i>
                                </div>
                                <h3 class="mb-1"><?php echo count(array_filter($quizzes_data, function($q) { return $q['tipo'] === 'exercicio'; })); ?></h3>
                                <p class="text-muted mb-0">Exercícios</p>
                            </div>
                        </div>
                    </div>

                    <!-- Quizzes List -->
                    <div class="row">
                        <?php if (empty($quizzes_data)): ?>
                            <div class="col-12">
                                <div class="text-center py-5">
                                    <i class="fas fa-question-circle fa-4x text-muted mb-4"></i>
                                    <h4 class="text-muted">Nenhum quiz encontrado</h4>
                                    <p class="text-muted">Crie seu primeiro quiz para começar a avaliar seus alunos.</p>
                                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#quizModal">
                                        <i class="fas fa-plus me-2"></i>Criar Primeiro Quiz
                                    </button>
                                </div>
                            </div>
                        <?php else: ?>
                            <?php foreach ($quizzes_data as $quiz_item): ?>
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="quiz-card p-4 h-100">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <h5 class="mb-0"><?php echo htmlspecialchars($quiz_item['titulo']); ?></h5>
                                        <span class="type-badge type-<?php echo $quiz_item['tipo']; ?>">
                                            <?php echo ucfirst($quiz_item['tipo']); ?>
                                        </span>
                                    </div>
                                    
                                    <p class="text-muted mb-3">
                                        <?php echo htmlspecialchars(substr($quiz_item['descricao'], 0, 100)) . (strlen($quiz_item['descricao']) > 100 ? '...' : ''); ?>
                                    </p>
                                    
                                    <div class="mb-3">
                                        <small class="text-muted d-block">
                                            <i class="fas fa-book me-1"></i>
                                            <?php echo htmlspecialchars($quiz_item['curso_titulo']); ?>
                                        </small>
                                        <?php if ($quiz_item['tempo_limite']): ?>
                                        <small class="text-muted d-block">
                                            <i class="fas fa-clock me-1"></i>
                                            <?php echo $quiz_item['tempo_limite']; ?> minutos
                                        </small>
                                        <?php endif; ?>
                                        <small class="text-muted d-block">
                                            <i class="fas fa-redo me-1"></i>
                                            <?php echo $quiz_item['tentativas_maximas']; ?> tentativa(s)
                                        </small>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <a href="quiz-questoes.php?id=<?php echo $quiz_item['id']; ?>" class="btn btn-outline-primary btn-sm">
                                                <i class="fas fa-edit me-1"></i>Questões
                                            </a>
                                            <a href="quiz-relatorios.php?id=<?php echo $quiz_item['id']; ?>" class="btn btn-outline-info btn-sm">
                                                <i class="fas fa-chart-bar me-1"></i>Relatórios
                                            </a>
                                        </div>
                                        <div class="dropdown">
                                            <button class="btn btn-outline-secondary btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="#" onclick="editQuiz(<?php echo $quiz_item['id']; ?>)">
                                                    <i class="fas fa-edit me-2"></i>Editar
                                                </a></li>
                                                <li><a class="dropdown-item" href="#" onclick="duplicateQuiz(<?php echo $quiz_item['id']; ?>)">
                                                    <i class="fas fa-copy me-2"></i>Duplicar
                                                </a></li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li><a class="dropdown-item text-danger" href="#" onclick="deleteQuiz(<?php echo $quiz_item['id']; ?>)">
                                                    <i class="fas fa-trash me-2"></i>Excluir
                                                </a></li>
                                            </ul>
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

    <!-- Quiz Modal -->
    <div class="modal fade" id="quizModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Novo Quiz</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" id="quizForm">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="create_quiz">
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label class="form-label">Título do Quiz</label>
                                    <input type="text" class="form-control" name="titulo" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Tipo</label>
                                    <select class="form-select" name="tipo" required>
                                        <option value="avaliacao">Avaliação</option>
                                        <option value="exercicio">Exercício</option>
                                        <option value="prova">Prova</option>
                                        <option value="simulado">Simulado</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Descrição</label>
                            <textarea class="form-control" name="descricao" rows="3"></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Curso</label>
                                    <select class="form-select" name="curso_id" required>
                                        <option value="">Selecione um curso</option>
                                        <?php foreach ($courses_data as $course): ?>
                                        <option value="<?php echo $course['id']; ?>">
                                            <?php echo htmlspecialchars($course['titulo']); ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Ordem</label>
                                    <input type="number" class="form-control" name="ordem" value="0" min="0">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Tempo Limite (minutos)</label>
                                    <input type="number" class="form-control" name="tempo_limite" min="0">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Tentativas Máximas</label>
                                    <input type="number" class="form-control" name="tentativas_maximas" value="1" min="1">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Nota Mínima (%)</label>
                                    <input type="number" class="form-control" name="nota_minima" value="70" min="0" max="100">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Data de Início</label>
                                    <input type="datetime-local" class="form-control" name="data_inicio">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Data de Fim</label>
                                    <input type="datetime-local" class="form-control" name="data_fim">
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Instruções</label>
                            <textarea class="form-control" name="instrucoes" rows="3" placeholder="Instruções específicas para os alunos..."></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="permitir_revisao" checked>
                                    <label class="form-check-label">Permitir revisão das respostas</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="mostrar_respostas" checked>
                                    <label class="form-check-label">Mostrar respostas corretas</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="aleatorizar_questoes">
                                    <label class="form-check-label">Aleatorizar questões</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="aleatorizar_alternativas">
                                    <label class="form-check-label">Aleatorizar alternativas</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Salvar Quiz
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirmar Exclusão</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Tem certeza que deseja excluir este quiz? Esta ação não pode ser desfeita.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <form method="POST" class="d-inline">
                        <input type="hidden" name="action" value="delete_quiz">
                        <input type="hidden" name="quiz_id" id="deleteQuizId">
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-2"></i>Excluir
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    
    
<?php include '../templates/footer.php'; ?>



<script>

        function editQuiz(quizId) {
            // Implementar edição de quiz
            alert('Funcionalidade de edição será implementada em breve!');
        }
        
        function duplicateQuiz(quizId) {
            // Implementar duplicação de quiz
            alert('Funcionalidade de duplicação será implementada em breve!');
        }
        
        function deleteQuiz(quizId) {
            document.getElementById('deleteQuizId').value = quizId;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        }
    
</script>
<?php
$content = ob_get_clean();

// Renderizar layout
renderLayout($content, [
    'title' => 'Gerenciar Quizzes',
    'current_page' => 'quizzes',
    'user_type' => 'admin',
    'breadcrumbs' => [
        ['title' => 'Gerenciar Quizzes', 'url' => admin_url()]
    ]
]);
?>