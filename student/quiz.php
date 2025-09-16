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
Layout::setTitle('Quiz');
Layout::setCurrentPage('quiz');
Layout::setUserType('student');
Layout::addBreadcrumb('Quiz', student_url());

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

// Verificar se está logado
requireLogin();

$database = new Database();
$db = $database->getConnection();
$quiz = new Quiz($db);
$course = new Course($db);

$user_id = $_SESSION['user_id'];
$quiz_id = $_GET['id'] ?? null;
$message = '';
$message_type = '';

if (!$quiz_id) {
    header('Location: dashboard.php');
    exit;
}

// Carregar dados do quiz
$quiz->id = $quiz_id;
if (!$quiz->readOne()) {
    header('Location: dashboard.php');
    exit;
}

// Verificar se o aluno pode fazer o quiz
if (!$quiz->canStudentTakeQuiz($user_id, $quiz_id)) {
    $message = 'Você não está matriculado neste curso ou não tem permissão para fazer este quiz.';
    $message_type = 'danger';
} else {
    // Processar ações
    if ($_POST) {
        $action = $_POST['action'] ?? '';
        
        switch ($action) {
            case 'start_quiz':
                $result = $quiz->startAttempt($user_id, $quiz_id);
                if ($result['success']) {
                    header('Location: quiz.php?id=' . $quiz_id . '&attempt=' . $result['attempt_id']);
                    exit;
                } else {
                    $message = $result['message'];
                    $message_type = 'danger';
                }
                break;
                
            case 'save_answer':
                $attempt_id = $_POST['attempt_id'] ?? null;
                $questao_id = $_POST['questao_id'] ?? null;
                $resposta = $_POST['resposta'] ?? '';
                
                if ($attempt_id && $questao_id) {
                    if ($quiz->saveAnswer($attempt_id, $questao_id, $resposta)) {
                        $message = 'Resposta salva com sucesso!';
                        $message_type = 'success';
                    } else {
                        $message = 'Erro ao salvar resposta.';
                        $message_type = 'danger';
                    }
                }
                break;
                
            case 'finish_quiz':
                $attempt_id = $_POST['attempt_id'] ?? null;
                
                if ($attempt_id) {
                    $result = $quiz->finishAttempt($attempt_id);
                    if ($result['success']) {
                        $message = 'Quiz finalizado! Sua nota: ' . $result['nota'] . '%';
                        $message_type = 'success';
                    } else {
                        $message = $result['message'];
                        $message_type = 'danger';
                    }
                }
                break;
        }
    }
}

// Obter tentativas do aluno
$attempts = $quiz->getStudentAttempts($user_id, $quiz_id);
$attempts_data = [];
while ($row = $attempts->fetch(PDO::FETCH_ASSOC)) {
    $attempts_data[] = $row;
}

// Obter questões do quiz
$questions = $quiz->getQuestions($quiz_id);
$questions_data = [];
while ($row = $questions->fetch(PDO::FETCH_ASSOC)) {
    $questions_data[] = $row;
}

// Obter curso
$course->id = $quiz->curso_id;
$course->readOne();

$current_attempt = null;
if (isset($_GET['attempt'])) {
    $attempt_id = $_GET['attempt'];
    foreach ($attempts_data as $attempt) {
        if ($attempt['id'] == $attempt_id && $attempt['status'] == 'em_andamento') {
            $current_attempt = $attempt;
            break;
        }
    }
}
?>

<?php
$page_title = 'Quiz - Plataforma EAD';
$current_page = 'quiz';
include '../templates/header.php';
?>

    <div class="container-fluid">
        <div class="row">
            <?php include '../templates/student_sidebar.php'; ?>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
                <div class="main-content p-4">
                    <!-- Messages -->
                    <?php if ($message): ?>
                        <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
                            <i class="fas fa-<?php echo $message_type === 'success' ? 'check-circle' : 'exclamation-triangle'; ?> me-2"></i>
                            <?php echo htmlspecialchars($message); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if ($current_attempt): ?>
                        <!-- Quiz em Andamento -->
                        <div class="quiz-container">
                            <div class="quiz-header p-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h2><?php echo htmlspecialchars($quiz->titulo); ?></h2>
                                        <p class="mb-0"><?php echo htmlspecialchars($course->titulo); ?></p>
                                    </div>
                                    <div class="text-end">
                                        <?php if ($quiz->tempo_limite): ?>
                                        <div class="timer" id="timer">
                                            <i class="fas fa-clock me-2"></i>
                                            <span id="time-display"><?php echo $quiz->tempo_limite; ?>:00</span>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <div class="mt-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <small>Progresso</small>
                                        <small id="progress-text">0/<?php echo count($questions_data); ?></small>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar progress-bar-custom" id="progress-bar" style="width: 0%"></div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-4">
                                <form id="quiz-form" method="POST">
                                    <input type="hidden" name="action" value="save_answer">
                                    <input type="hidden" name="attempt_id" value="<?php echo $current_attempt['id']; ?>">
                                    
                                    <div id="questions-container">
                                        <?php foreach ($questions_data as $index => $question): ?>
                                        <div class="question-card p-4 mb-4" id="question-<?php echo $question['id']; ?>" style="display: <?php echo $index === 0 ? 'block' : 'none'; ?>;">
                                            <div class="d-flex justify-content-between align-items-start mb-3">
                                                <h5>Questão <?php echo $index + 1; ?></h5>
                                                <span class="badge bg-primary"><?php echo $question['pontuacao']; ?> pontos</span>
                                            </div>
                                            
                                            <p class="mb-4"><?php echo htmlspecialchars($question['pergunta']); ?></p>
                                            
                                            <?php if ($question['tipo'] === 'multipla_escolha'): ?>
                                                <?php
                                                $alternatives = $quiz->getQuestionAlternatives($question['id']);
                                                $alternatives_data = [];
                                                while ($alt = $alternatives->fetch(PDO::FETCH_ASSOC)) {
                                                    $alternatives_data[] = $alt;
                                                }
                                                ?>
                                                <?php foreach ($alternatives_data as $alt): ?>
                                                <div class="answer-option" onclick="selectAnswer(<?php echo $question['id']; ?>, '<?php echo htmlspecialchars($alt['texto']); ?>')">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="questao_<?php echo $question['id']; ?>" value="<?php echo htmlspecialchars($alt['texto']); ?>">
                                                        <label class="form-check-label">
                                                            <?php echo htmlspecialchars($alt['texto']); ?>
                                                        </label>
                                                    </div>
                                                </div>
                                                <?php endforeach; ?>
                                                
                                            <?php elseif ($question['tipo'] === 'verdadeiro_falso'): ?>
                                                <div class="answer-option" onclick="selectAnswer(<?php echo $question['id']; ?>, 'Verdadeiro')">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="questao_<?php echo $question['id']; ?>" value="Verdadeiro">
                                                        <label class="form-check-label">Verdadeiro</label>
                                                    </div>
                                                </div>
                                                <div class="answer-option" onclick="selectAnswer(<?php echo $question['id']; ?>, 'Falso')">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="questao_<?php echo $question['id']; ?>" value="Falso">
                                                        <label class="form-check-label">Falso</label>
                                                    </div>
                                                </div>
                                                
                                            <?php elseif ($question['tipo'] === 'dissertativa'): ?>
                                                <textarea class="form-control" name="questao_<?php echo $question['id']; ?>" rows="5" placeholder="Digite sua resposta aqui..."></textarea>
                                                
                                            <?php elseif ($question['tipo'] === 'numerica'): ?>
                                                <input type="number" class="form-control" name="questao_<?php echo $question['id']; ?>" placeholder="Digite sua resposta numérica...">
                                            <?php endif; ?>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center mt-4">
                                        <button type="button" class="btn btn-outline-secondary" id="prev-btn" onclick="previousQuestion()" style="display: none;">
                                            <i class="fas fa-arrow-left me-2"></i>Anterior
                                        </button>
                                        <div>
                                            <button type="button" class="btn btn-outline-primary me-2" onclick="saveProgress()">
                                                <i class="fas fa-save me-2"></i>Salvar Progresso
                                            </button>
                                            <button type="button" class="btn btn-primary" id="next-btn" onclick="nextQuestion()">
                                                Próxima<i class="fas fa-arrow-right ms-2"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        
                    <?php else: ?>
                        <!-- Início do Quiz -->
                        <div class="quiz-container">
                            <div class="quiz-header p-4">
                                <h2><?php echo htmlspecialchars($quiz->titulo); ?></h2>
                                <p class="mb-0"><?php echo htmlspecialchars($course->titulo); ?></p>
                            </div>
                            
                            <div class="p-4">
                                <div class="row">
                                    <div class="col-md-8">
                                        <h4>Instruções</h4>
                                        <p><?php echo htmlspecialchars($quiz->descricao); ?></p>
                                        
                                        <?php if ($quiz->instrucoes): ?>
                                        <div class="alert alert-info">
                                            <h6><i class="fas fa-info-circle me-2"></i>Instruções Especiais</h6>
                                            <p class="mb-0"><?php echo nl2br(htmlspecialchars($quiz->instrucoes)); ?></p>
                                        </div>
                                        <?php endif; ?>
                                        
                                        <div class="row mb-4">
                                            <div class="col-md-6">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <h6><i class="fas fa-question-circle me-2"></i>Questões</h6>
                                                        <p class="mb-0"><?php echo count($questions_data); ?> questões</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <h6><i class="fas fa-clock me-2"></i>Tempo</h6>
                                                        <p class="mb-0"><?php echo $quiz->tempo_limite ? $quiz->tempo_limite . ' minutos' : 'Sem limite'; ?></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row mb-4">
                                            <div class="col-md-6">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <h6><i class="fas fa-redo me-2"></i>Tentativas</h6>
                                                        <p class="mb-0"><?php echo $quiz->tentativas_maximas; ?> tentativa(s)</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <h6><i class="fas fa-trophy me-2"></i>Nota Mínima</h6>
                                                        <p class="mb-0"><?php echo $quiz->nota_minima; ?>%</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4">
                                        <div class="card">
                                            <div class="card-header">
                                                <h5 class="mb-0">Suas Tentativas</h5>
                                            </div>
                                            <div class="card-body">
                                                <?php if (empty($attempts_data)): ?>
                                                    <p class="text-muted">Nenhuma tentativa realizada ainda.</p>
                                                <?php else: ?>
                                                    <?php foreach ($attempts_data as $attempt): ?>
                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <small><?php echo date('d/m/Y H:i', strtotime($attempt['data_inicio'])); ?></small>
                                                        <span class="badge bg-<?php echo $attempt['status'] === 'concluida' ? 'success' : 'warning'; ?>">
                                                            <?php echo $attempt['nota'] ? $attempt['nota'] . '%' : ucfirst($attempt['status']); ?>
                                                        </span>
                                                    </div>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        
                                        <?php if (count($attempts_data) < $quiz->tentativas_maximas): ?>
                                        <form method="POST" class="mt-3">
                                            <input type="hidden" name="action" value="start_quiz">
                                            <button type="submit" class="btn btn-primary w-100">
                                                <i class="fas fa-play me-2"></i>Iniciar Quiz
                                            </button>
                                        </form>
                                        <?php else: ?>
                                        <div class="alert alert-warning mt-3">
                                            <i class="fas fa-exclamation-triangle me-2"></i>
                                            Você já utilizou todas as tentativas disponíveis.
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    
    
<?php include '../templates/footer.php'; ?>



<script>

        let currentQuestion = 0;
        let totalQuestions = <?php echo count($questions_data); ?>;
        let timeLeft = <?php echo $quiz->tempo_limite ? $quiz->tempo_limite * 60 : 0; ?>;
        let timerInterval;

        // Timer
        if (timeLeft > 0) {
            timerInterval = setInterval(updateTimer, 1000);
        }

        function updateTimer() {
            const minutes = Math.floor(timeLeft / 60);
            const seconds = timeLeft % 60;
            document.getElementById('time-display').textContent = 
                minutes.toString().padStart(2, '0') + ':' + seconds.toString().padStart(2, '0');
            
            if (timeLeft <= 0) {
                clearInterval(timerInterval);
                finishQuiz();
            }
            
            timeLeft--;
        }

        function selectAnswer(questionId, answer) {
            // Remove seleção anterior
            const question = document.getElementById('question-' + questionId);
            const options = question.querySelectorAll('.answer-option');
            options.forEach(option => option.classList.remove('selected'));
            
            // Adiciona seleção atual
            event.currentTarget.classList.add('selected');
            
            // Marca o radio button
            const radio = event.currentTarget.querySelector('input[type="radio"]');
            if (radio) {
                radio.checked = true;
            }
        }

        function nextQuestion() {
            if (currentQuestion < totalQuestions - 1) {
                document.getElementById('question-' + (currentQuestion + 1)).style.display = 'none';
                currentQuestion++;
                document.getElementById('question-' + (currentQuestion + 1)).style.display = 'block';
                
                updateNavigation();
            } else {
                finishQuiz();
            }
        }

        function previousQuestion() {
            if (currentQuestion > 0) {
                document.getElementById('question-' + (currentQuestion + 1)).style.display = 'none';
                currentQuestion--;
                document.getElementById('question-' + (currentQuestion + 1)).style.display = 'block';
                
                updateNavigation();
            }
        }

        function updateNavigation() {
            const prevBtn = document.getElementById('prev-btn');
            const nextBtn = document.getElementById('next-btn');
            
            prevBtn.style.display = currentQuestion > 0 ? 'block' : 'none';
            nextBtn.textContent = currentQuestion < totalQuestions - 1 ? 'Próxima' : 'Finalizar';
            
            // Atualizar progresso
            const progress = ((currentQuestion + 1) / totalQuestions) * 100;
            document.getElementById('progress-bar').style.width = progress + '%';
            document.getElementById('progress-text').textContent = (currentQuestion + 1) + '/' + totalQuestions;
        }

        function saveProgress() {
            // Salvar respostas atuais
            const form = document.getElementById('quiz-form');
            const formData = new FormData(form);
            
            fetch('quiz.php?id=<?php echo $quiz_id; ?>&attempt=<?php echo $current_attempt['id']; ?>', {
                method: 'POST',
                body: formData
            }).then(response => {
                if (response.ok) {
                    alert('Progresso salvo com sucesso!');
                }
            });
        }

        function finishQuiz() {
            if (confirm('Tem certeza que deseja finalizar o quiz?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="action" value="finish_quiz">
                    <input type="hidden" name="attempt_id" value="<?php echo $current_attempt['id']; ?>">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }

        // Auto-save a cada 30 segundos
        if (<?php echo $current_attempt ? 'true' : 'false'; ?>) {
            setInterval(saveProgress, 30000);
        }
    
</script>
<?php
$content = ob_get_clean();

// Renderizar layout
renderLayout($content, [
    'title' => 'Quiz',
    'current_page' => 'quiz',
    'user_type' => 'student',
    'breadcrumbs' => [
        ['title' => 'Quiz', 'url' => student_url()]
    ]
]);
?>