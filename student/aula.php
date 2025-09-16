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
Layout::setTitle('Aula');
Layout::setCurrentPage('aula');
Layout::setUserType('student');
Layout::addBreadcrumb('Aula', student_url());

// Adicionar CSS externo


// Adicionar JS externo


// Conteúdo da página
ob_start();
?>
<?php
session_start();
require_once '../config/database.php';
require_once '../classes/Lesson.php';
require_once '../classes/Course.php';

// Verificar se está logado
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}

$database = new Database();
$db = $database->getConnection();
$lesson = new Lesson($db);
$course = new Course($db);

// Obter ID da aula
$aula_id = $_GET['id'] ?? 0;

if (!$aula_id) {
    header('Location: dashboard.php');
    exit();
}

// Buscar dados da aula
$lesson->id = $aula_id;
if (!$lesson->readOne()) {
    header('Location: dashboard.php');
    exit();
}

// Buscar dados do curso
$course->id = $lesson->curso_id;
$course->readOne();

// Incrementar visualizações
$lesson->incrementViews();

// Registrar progresso do aluno
$progresso_data = [
    'status' => 'em_andamento',
    'progresso_percentual' => 0,
    'tempo_assistido' => 0,
    'data_inicio' => date('Y-m-d H:i:s'),
    'data_conclusao' => null
];
$lesson->updateProgress($_SESSION['user_id'], $aula_id, $progresso_data);
?>

<?php
$page_title = 'Aula - Plataforma EAD';
$current_page = 'aula';
include '../templates/header.php';
?>

    <div class="container-fluid">
        <div class="row">
            <?php include '../templates/student_sidebar.php'; ?>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
                <div class="main-content p-4" style="background: #f8f9fa; min-height: 100vh;">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="meus-cursos.php">Meus Cursos</a></li>
                <li class="breadcrumb-item"><a href="curso.php?id=<?php echo $course->id; ?>"><?php echo htmlspecialchars($course->titulo); ?></a></li>
                <li class="breadcrumb-item active"><?php echo htmlspecialchars($lesson->titulo); ?></li>
            </ol>
        </nav>

        <div class="row">
            <!-- Player de Vídeo -->
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body p-0">
                        <?php if ($lesson->video_arquivo): ?>
                            <div class="video-container" id="videoContainer">
                                <video id="videoPlayer" preload="metadata" controls>
                                    <source src="../uploads/lessons/videos/<?php echo $lesson->video_arquivo; ?>" type="video/mp4">
                                    Seu navegador não suporta o elemento de vídeo.
                                </video>
                                <button class="fullscreen-btn" onclick="toggleFullscreen()">
                                    <i class="fas fa-expand"></i>
                                </button>
                            </div>
                            
                            <!-- Controles customizados -->
                            <div class="video-controls" id="videoControls">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <div class="progress-bar-custom mb-2" onclick="seek(event)">
                                            <div class="progress-bar-fill" id="progressBar" style="width: 0%"></div>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span class="time-display" id="currentTime">00:00</span>
                                            <span class="time-display" id="duration">00:00</span>
                                        </div>
                                    </div>
                                    <div class="col-md-4 text-end">
                                        <button class="control-btn" onclick="togglePlay()" id="playBtn">
                                            <i class="fas fa-play"></i>
                                        </button>
                                        <button class="control-btn" onclick="toggleMute()" id="muteBtn">
                                            <i class="fas fa-volume-up"></i>
                                        </button>
                                        <button class="control-btn" onclick="toggleFullscreen()">
                                            <i class="fas fa-expand"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="video-container d-flex align-items-center justify-content-center">
                                <div class="text-center text-white">
                                    <i class="fas fa-video fa-3x mb-3"></i>
                                    <h4>Vídeo não disponível</h4>
                                    <p>Esta aula não possui vídeo associado.</p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Conteúdo da Aula -->
                <div class="lesson-content mt-4">
                    <h2><?php echo htmlspecialchars($lesson->titulo); ?></h2>
                    <p class="text-muted mb-4"><?php echo htmlspecialchars($lesson->descricao); ?></p>
                    
                    <?php if ($lesson->conteudo): ?>
                        
                            <?php echo $lesson->conteudo; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <?php include '../templates/student_sidebar.php'; ?>
                        <div class="row mb-2">
                            <div class="col-4"><strong>Tipo:</strong></div>
                            <div class="col-8">
                                <span class="badge bg-primary">
                                    <?php echo ucfirst($lesson->tipo_aula); ?>
                                </span>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-4"><strong>Visualizações:</strong></div>
                            <div class="col-8"><?php echo $lesson->visualizacoes; ?></div>
                        </div>
                        <div class="row">
                            <div class="col-4"><strong>Status:</strong></div>
                            <div class="col-8">
                                <span class="badge bg-<?php echo $lesson->status == 'publicado' ? 'success' : 'warning'; ?>">
                                    <?php echo ucfirst($lesson->status); ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Materiais da Aula -->
                <?php if ($lesson->material_arquivo): ?>
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-download me-2"></i>Materiais</h5>
                        </div>
                        <div class="card-body">
                            <div class="material-item">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-file-<?php echo strtolower($lesson->material_tipo); ?> fa-2x text-primary me-3"></i>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">Material da Aula</h6>
                                        <small class="text-muted">
                                            <?php echo $lesson->material_tipo; ?> • 
                                            <?php echo number_format($lesson->material_tamanho / 1024, 1); ?> KB
                                        </small>
                                    </div>
                                    <a href="../uploads/lessons/materials/<?php echo $lesson->material_arquivo; ?>" 
                                       class="btn btn-sm btn-outline-primary" download>
                                        <i class="fas fa-download"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Progresso -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Seu Progresso</h5>
                    </div>
                    <div class="card-body">
                        <div class="progress mb-3" style="height: 20px;">
                            <div class="progress-bar" id="progressBar" role="progressbar" style="width: 0%">
                                0%
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <small class="text-muted">Tempo assistido:</small>
                            <small class="text-muted" id="timeWatched">0 min</small>
                        </div>
                        <button class="btn btn-success btn-sm mt-2 w-100" onclick="markAsCompleted()" id="completeBtn">
                            <i class="fas fa-check me-1"></i>
                            Marcar como Concluída
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
                </div>
            </div>
        </div>
    </div>
<?php include '../templates/footer.php'; ?>



<script>

        const video = document.getElementById('videoPlayer');
        const playBtn = document.getElementById('playBtn');
        const muteBtn = document.getElementById('muteBtn');
        const progressBar = document.getElementById('progressBar');
        const currentTimeEl = document.getElementById('currentTime');
        const durationEl = document.getElementById('duration');
        const timeWatchedEl = document.getElementById('timeWatched');
        const completeBtn = document.getElementById('completeBtn');

        let timeWatched = 0;
        let isCompleted = false;

        // Event listeners do vídeo
        if (video) {
            video.addEventListener('loadedmetadata', function() {
                durationEl.textContent = formatTime(video.duration);
            });

            video.addEventListener('timeupdate', function() {
                const progress = (video.currentTime / video.duration) * 100;
                progressBar.style.width = progress + '%';
                currentTimeEl.textContent = formatTime(video.currentTime);
                
                // Atualizar tempo assistido
                timeWatched = Math.floor(video.currentTime);
                timeWatchedEl.textContent = timeWatched + ' min';
                
                // Salvar progresso a cada 30 segundos
                if (timeWatched % 30 === 0) {
                    saveProgress();
                }
            });

            video.addEventListener('ended', function() {
                markAsCompleted();
            });

            video.addEventListener('play', function() {
                playBtn.innerHTML = '<i class="fas fa-pause"></i>';
            });

            video.addEventListener('pause', function() {
                playBtn.innerHTML = '<i class="fas fa-play"></i>';
            });
        }

        // Funções de controle
        function togglePlay() {
            if (video.paused) {
                video.play();
            } else {
                video.pause();
            }
        }

        function toggleMute() {
            video.muted = !video.muted;
            muteBtn.innerHTML = video.muted ? '<i class="fas fa-volume-mute"></i>' : '<i class="fas fa-volume-up"></i>';
        }

        function seek(event) {
            const rect = event.currentTarget.getBoundingClientRect();
            const pos = (event.clientX - rect.left) / rect.width;
            video.currentTime = pos * video.duration;
        }

        function toggleFullscreen() {
            const container = document.getElementById('videoContainer');
            if (!document.fullscreenElement) {
                container.requestFullscreen().catch(err => {
                    console.log('Erro ao entrar em tela cheia:', err);
                });
            } else {
                document.exitFullscreen();
            }
        }

        function formatTime(seconds) {
            const mins = Math.floor(seconds / 60);
            const secs = Math.floor(seconds % 60);
            return `${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
        }

        function saveProgress() {
            // Salvar progresso via AJAX
            fetch('save_progress.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    aula_id: <?php echo $aula_id; ?>,
                    progresso_percentual: Math.floor((video.currentTime / video.duration) * 100),
                    tempo_assistido: timeWatched
                })
            });
        }

        function markAsCompleted() {
            if (!isCompleted) {
                isCompleted = true;
                completeBtn.innerHTML = '<i class="fas fa-check me-1"></i>Concluída';
                completeBtn.classList.remove('btn-success');
                completeBtn.classList.add('btn-outline-success');
                completeBtn.disabled = true;
                
                // Salvar como concluída
                fetch('save_progress.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        aula_id: <?php echo $aula_id; ?>,
                        status: 'concluida',
                        progresso_percentual: 100,
                        tempo_assistido: timeWatched
                    })
                });
            }
        }

        // Atalhos de teclado
        document.addEventListener('keydown', function(e) {
            if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') return;
            
            switch(e.code) {
                case 'Space':
                    e.preventDefault();
                    togglePlay();
                    break;
                case 'KeyM':
                    e.preventDefault();
                    toggleMute();
                    break;
                case 'KeyF':
                    e.preventDefault();
                    toggleFullscreen();
                    break;
            }
        });
    
</script>
<?php
$content = ob_get_clean();

// Renderizar layout
renderLayout($content, [
    'title' => 'Aula',
    'current_page' => 'aula',
    'user_type' => 'student',
    'breadcrumbs' => [
        ['title' => 'Aula', 'url' => student_url()]
    ]
]);
?>