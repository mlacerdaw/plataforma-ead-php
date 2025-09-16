<?php
// Arquivo atualizado automaticamente para o sistema de layout centralizado
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../classes/Course.php';
require_once __DIR__ . '/../classes/Enrollment.php';
require_once __DIR__ . '/../classes/Classroom.php';

require_once __DIR__ . '/../includes/layout.php';

// Verificar permissões
requireLogin();

// Configurar layout
Layout::setTitle('Minhas Matrículas');
Layout::setCurrentPage('matriculas');
Layout::setUserType('student');
Layout::addBreadcrumb('Minhas Matrículas', student_url());

// Adicionar CSS externo


// Adicionar JS externo


// Conteúdo da página
ob_start();
?>
<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../classes/Course.php';
require_once __DIR__ . '/../classes/Enrollment.php';
require_once __DIR__ . '/../classes/Classroom.php';

// Verificar se está logado
requireLogin();

$database = new Database();
$db = $database->getConnection();
$course = new Course($db);
$enrollment = new Enrollment($db);
$classroom = new Classroom($db);

$user_id = $_SESSION['user_id'];
$message = '';
$message_type = '';

// Processar matrícula
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'enroll') {
    $curso_id = $_POST['curso_id'] ?? null;
    $turma_id = $_POST['turma_id'] ?? null;
    
    if ($curso_id) {
        $enrollment->aluno_id = $user_id;
        $enrollment->curso_id = $curso_id;
        $enrollment->turma_id = $turma_id;
        
        $result = $enrollment->create();
        
        if ($result['success']) {
            $message = $result['message'];
            $message_type = 'success';
            
            // Enviar email de confirmação (opcional)
            $course->id = $curso_id;
            if ($course->readOne()) {
                $enrollment->sendConfirmationEmail($_SESSION['user_email'], $course->titulo);
            }
        } else {
            $message = $result['message'];
            $message_type = 'danger';
        }
    }
}

// Obter cursos disponíveis para matrícula
$available_courses = $enrollment->getAvailableCourses($user_id);
$courses_data = [];
while ($row = $available_courses->fetch(PDO::FETCH_ASSOC)) {
    $courses_data[] = $row;
}

// Obter matrículas ativas do aluno
$my_enrollments = $enrollment->readByStudent($user_id);
$enrollments_data = [];
while ($row = $my_enrollments->fetch(PDO::FETCH_ASSOC)) {
    $enrollments_data[] = $row;
}
?>

<?php
$page_title = 'Minhas Matrículas - Plataforma EAD';
$current_page = 'matriculas';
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
                            <h2>Matrículas</h2>
                            <p class="text-muted mb-0">Gerencie suas matrículas e encontre novos cursos</p>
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

                    <!-- Tabs -->
                    <ul class="nav nav-tabs mb-4" id="matriculasTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="available-tab" data-bs-toggle="tab" data-bs-target="#available" type="button" role="tab">
                                <i class="fas fa-search me-2"></i>Cursos Disponíveis
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="my-enrollments-tab" data-bs-toggle="tab" data-bs-target="#my-enrollments" type="button" role="tab">
                                <i class="fas fa-book me-2"></i>Minhas Matrículas
                                <span class="badge bg-primary ms-2"><?php echo count($enrollments_data); ?></span>
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content" id="matriculasTabsContent">
                        <!-- Cursos Disponíveis -->
                        <div class="tab-pane fade show active" id="available" role="tabpanel">
                            <div class="p-4">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <h4>Cursos Disponíveis para Matrícula</h4>
                                    <div class="d-flex gap-2">
                                        <select class="form-select" style="width: auto;" id="categoryFilter">
                                            <option value="">Todas as Categorias</option>
                                            <option value="programacao">Programação</option>
                                            <option value="design">Design</option>
                                            <option value="marketing">Marketing</option>
                                        </select>
                                        <button class="btn btn-outline-secondary" onclick="filterCourses()">
                                            <i class="fas fa-filter me-2"></i>Filtrar
                                        </button>
                                    </div>
                                </div>

                                <!-- Search Bar -->
                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="fas fa-search"></i>
                                            </span>
                                            <input type="text" class="form-control" placeholder="Buscar cursos..." id="searchInput">
                                        </div>
                                    </div>
                                </div>

                                <!-- Courses Grid -->
                                <?php if (empty($courses_data)): ?>
                                    <div class="text-center py-5">
                                        <i class="fas fa-graduation-cap fa-4x text-muted mb-4"></i>
                                        <h4 class="text-muted">Nenhum curso disponível</h4>
                                        <p class="text-muted">Você já está matriculado em todos os cursos disponíveis ou não há cursos ativos no momento.</p>
                                    </div>
                                <?php else: ?>
                                    <div class="row" id="coursesGrid">
                                        <?php foreach ($courses_data as $course): ?>
                                        <div class="col-md-6 col-lg-4 mb-4 course-item" data-category="<?php echo strtolower($course['categoria_nome'] ?? ''); ?>" data-title="<?php echo strtolower($course['titulo']); ?>">
                                            <div class="course-card h-100">
                                                <div class="course-image">
                                                    <?php if ($course['imagem']): ?>
                                                        <img src="../uploads/courses/<?php echo htmlspecialchars($course['imagem']); ?>" alt="<?php echo htmlspecialchars($course['titulo']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                                    <?php else: ?>
                                                        <i class="fas fa-book"></i>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="card-body p-4">
                                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                                        <h5 class="card-title mb-0"><?php echo htmlspecialchars($course['titulo']); ?></h5>
                                                        <div class="price-tag">
                                                            R$ <?php echo number_format($course['preco'], 2, ',', '.'); ?>
                                                        </div>
                                                    </div>
                                                    
                                                    <p class="card-text text-muted mb-3">
                                                        <?php echo htmlspecialchars(substr($course['descricao'], 0, 100)) . (strlen($course['descricao']) > 100 ? '...' : ''); ?>
                                                    </p>
                                                    
                                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                                        <small class="text-muted">
                                                            <i class="fas fa-clock me-1"></i><?php echo $course['carga_horaria']; ?> horas
                                                        </small>
                                                        <small class="text-muted">
                                                            <i class="fas fa-users me-1"></i><?php echo $course['turmas_disponiveis']; ?> turmas
                                                        </small>
                                                    </div>
                                                    
                                                    <div class="d-grid gap-2">
                                                        <button class="btn btn-primary" onclick="viewCourseDetails(<?php echo $course['id']; ?>)">
                                                            <i class="fas fa-eye me-2"></i>Ver Detalhes
                                                        </button>
                                                        <button class="btn btn-outline-primary" onclick="enrollCourse(<?php echo $course['id']; ?>)">
                                                            <i class="fas fa-plus me-2"></i>Matricular-se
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

                        <!-- Minhas Matrículas -->
                        <div class="tab-pane fade" id="my-enrollments" role="tabpanel">
                            <div class="p-4">
                                <h4>Minhas Matrículas</h4>
                                
                                <?php if (empty($enrollments_data)): ?>
                                    <div class="text-center py-5">
                                        <i class="fas fa-book-open fa-4x text-muted mb-4"></i>
                                        <h4 class="text-muted">Nenhuma matrícula encontrada</h4>
                                        <p class="text-muted">Você ainda não está matriculado em nenhum curso.</p>
                                        <a href="#available" class="btn btn-primary" data-bs-toggle="tab">
                                            <i class="fas fa-search me-2"></i>Ver Cursos Disponíveis
                                        </a>
                                    </div>
                                <?php else: ?>
                                    <div class="row">
                                        <?php foreach ($enrollments_data as $enrollment): ?>
                                        <div class="col-md-6 col-lg-4 mb-4">
                                            <div class="enrollment-card p-4 h-100">
                                                <div class="d-flex justify-content-between align-items-start mb-3">
                                                    <h5 class="mb-0"><?php echo htmlspecialchars($enrollment['curso_titulo']); ?></h5>
                                                    <span class="status-badge status-<?php echo $enrollment['status']; ?>">
                                                        <?php echo ucfirst($enrollment['status']); ?>
                                                    </span>
                                                </div>
                                                
                                                <p class="text-muted mb-3">
                                                    <?php echo htmlspecialchars($enrollment['curso_descricao']); ?>
                                                </p>
                                                
                                                <div class="mb-3">
                                                    <small class="text-muted d-block">
                                                        <i class="fas fa-calendar me-1"></i>
                                                        Matriculado em: <?php echo date('d/m/Y', strtotime($enrollment['data_matricula'])); ?>
                                                    </small>
                                                    <?php if ($enrollment['turma_nome']): ?>
                                                    <small class="text-muted d-block">
                                                        <i class="fas fa-users me-1"></i>
                                                        Turma: <?php echo htmlspecialchars($enrollment['turma_nome']); ?>
                                                    </small>
                                                    <?php endif; ?>
                                                </div>
                                                
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <a href="curso.php?id=<?php echo $enrollment['curso_id']; ?>" class="btn btn-primary btn-sm">
                                                        <i class="fas fa-play me-1"></i>Acessar Curso
                                                    </a>
                                                    <?php if ($enrollment['status'] === 'ativa' && $enrollment['data_inicio'] > date('Y-m-d')): ?>
                                                    <button class="btn btn-outline-danger btn-sm" onclick="cancelEnrollment(<?php echo $enrollment['id']; ?>)">
                                                        <i class="fas fa-times me-1"></i>Cancelar
                                                    </button>
                                                    <?php endif; ?>
                                                </div>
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

    <!-- Course Details Modal -->
    <div class="modal fade" id="courseDetailsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detalhes do Curso</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="courseDetailsContent">
                        <div class="text-center py-4">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Carregando...</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                    <button type="button" class="btn btn-primary" id="enrollButton">
                        <i class="fas fa-plus me-2"></i>Matricular-se
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Enrollment Modal -->
    <div class="modal fade" id="enrollmentModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirmar Matrícula</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" id="enrollmentForm">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="enroll">
                        <input type="hidden" name="curso_id" id="enrollCourseId">
                        
                        <div id="enrollmentContent">
                            <div class="text-center py-4">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Carregando...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-check me-2"></i>Confirmar Matrícula
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    
    
<?php include '../templates/footer.php'; ?>



<script>

        let currentCourseId = null;

        function viewCourseDetails(courseId) {
            currentCourseId = courseId;
            document.getElementById('courseDetailsContent').innerHTML = `
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Carregando...</span>
                    </div>
                </div>
            `;
            
            // Simular carregamento de detalhes do curso
            setTimeout(() => {
                document.getElementById('courseDetailsContent').innerHTML = `
                    <div class="row">
                        <div class="col-md-4">
                            <div class="course-image" style="height: 150px; border-radius: 10px;">
                                <i class="fas fa-book fa-2x"></i>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <h4>Detalhes do Curso</h4>
                            <p class="text-muted">Informações detalhadas sobre o curso selecionado.</p>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-clock me-2"></i>Carga Horária: 40 horas</li>
                                <li><i class="fas fa-certificate me-2"></i>Certificado de Conclusão</li>
                                <li><i class="fas fa-video me-2"></i>Aulas em Vídeo</li>
                                <li><i class="fas fa-file-pdf me-2"></i>Material de Apoio</li>
                            </ul>
                        </div>
                    </div>
                `;
            }, 1000);
            
            new bootstrap.Modal(document.getElementById('courseDetailsModal')).show();
        }
        
        function enrollCourse(courseId) {
            currentCourseId = courseId;
            document.getElementById('enrollCourseId').value = courseId;
            
            document.getElementById('enrollmentContent').innerHTML = `
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Carregando...</span>
                    </div>
                </div>
            `;
            
            // Simular carregamento de turmas disponíveis
            setTimeout(() => {
                document.getElementById('enrollmentContent').innerHTML = `
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Você será matriculado no curso selecionado. A matrícula será ativada imediatamente.
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Observações (opcional)</label>
                        <textarea class="form-control" name="observacoes" rows="3" placeholder="Deixe uma observação sobre sua matrícula..."></textarea>
                    </div>
                `;
            }, 1000);
            
            new bootstrap.Modal(document.getElementById('enrollmentModal')).show();
        }

        function cancelEnrollment(enrollmentId) {
            if (confirm('Tem certeza que deseja cancelar esta matrícula?')) {
                // Implementar cancelamento de matrícula
                alert('Funcionalidade de cancelamento será implementada em breve!');
            }
        }

        function filterCourses() {
            const category = document.getElementById('categoryFilter').value;
            const search = document.getElementById('searchInput').value.toLowerCase();
            const courses = document.querySelectorAll('.course-item');
            
            courses.forEach(course => {
                const courseCategory = course.dataset.category;
                const courseTitle = course.dataset.title;
                
                const categoryMatch = !category || courseCategory.includes(category);
                const searchMatch = !search || courseTitle.includes(search);
                
                if (categoryMatch && searchMatch) {
                    course.style.display = 'block';
                } else {
                    course.style.display = 'none';
                }
            });
        }

        // Filtrar ao digitar na busca
        document.getElementById('searchInput').addEventListener('input', filterCourses);

        // Verificar se há parâmetro de matrícula na URL
        const urlParams = new URLSearchParams(window.location.search);
        const enrollCourseId = urlParams.get('enroll');
        if (enrollCourseId) {
            // Abrir modal de matrícula automaticamente
            setTimeout(() => {
                enrollCourse(enrollCourseId);
            }, 500);
        }
    
</script>
<?php
$content = ob_get_clean();

// Renderizar layout
renderLayout($content, [
    'title' => 'Minhas Matrículas',
    'current_page' => 'matriculas',
    'user_type' => 'student',
    'breadcrumbs' => [
        ['title' => 'Minhas Matrículas', 'url' => student_url()]
    ]
]);
?>