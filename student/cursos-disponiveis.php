<?php
// Arquivo atualizado automaticamente para o sistema de layout centralizado
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../classes/Course.php';

require_once __DIR__ . '/../includes/layout.php';

// Verificar permissões
requireLogin();

// Configurar layout
Layout::setTitle('Cursos Disponíveis');
Layout::setCurrentPage('cursos-disponiveis');
Layout::setUserType('student');
Layout::addBreadcrumb('Cursos Disponíveis', student_url());

// Adicionar CSS externo


// Adicionar JS externo


// Conteúdo da página
ob_start();
?>
<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../classes/Course.php';

// Verificar se está logado
requireLogin();

$database = new Database();
$db = $database->getConnection();
$course = new Course($db);

// Listar cursos disponíveis
$courses = $course->read();
$courses_data = [];
while ($row = $courses->fetch(PDO::FETCH_ASSOC)) {
    if ($row['ativo']) {
        $courses_data[] = $row;
    }
}
?>

<?php
$page_title = 'Cursos Disponíveis - Plataforma EAD';
$current_page = 'cursos-disponiveis';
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
                            <h2>Cursos Disponíveis</h2>
                            <p class="text-muted mb-0">Escolha um curso e comece sua jornada de aprendizado</p>
                        </div>
                        <div class="d-flex gap-2">
                            <select class="form-select" style="width: auto;">
                                <option>Todos os Cursos</option>
                                <option>Programação</option>
                                <option>Design</option>
                                <option>Marketing</option>
                            </select>
                            <button class="btn btn-outline-secondary">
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
                                <input type="text" class="form-control" placeholder="Buscar cursos...">
                            </div>
                        </div>
                    </div>

                    <!-- Courses Grid -->
                    <?php if (empty($courses_data)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-book fa-4x text-muted mb-4"></i>
                            <h4 class="text-muted">Nenhum curso disponível</h4>
                            <p class="text-muted">Novos cursos serão adicionados em breve.</p>
                        </div>
                    <?php else: ?>
                        <div class="row">
                            <?php foreach ($courses_data as $course): ?>
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="course-card h-100">
                                    <div class="course-image">
                                        <i class="fas fa-book"></i>
                                    </div>
                                    <div class="card-body p-4">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <h5 class="card-title mb-0"><?php echo htmlspecialchars($course['titulo']); ?></h5>
                                            <div class="price-tag">
                                                R$ <?php echo number_format($course['preco'], 2, ',', '.'); ?>
                                            </div>
                                        </div>
                                        
                                        <p class="card-text text-muted mb-3">
                                            <?php echo htmlspecialchars($course['descricao']); ?>
                                        </p>
                                        
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <small class="text-muted">
                                                <i class="fas fa-clock me-1"></i><?php echo $course['carga_horaria']; ?> horas
                                            </small>
                                            <small class="text-muted">
                                                <i class="fas fa-users me-1"></i>Turmas disponíveis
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

    
    
<?php include '../templates/footer.php'; ?>



<script>

        function viewCourseDetails(courseId) {
            // Simular carregamento de detalhes do curso
            document.getElementById('courseDetailsContent').innerHTML = `
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Carregando...</span>
                    </div>
                </div>
            `;
            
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
            if (confirm('Deseja se matricular neste curso?')) {
                // Redirecionar para a página de matrículas
                window.location.href = 'matriculas.php?enroll=' + courseId;
            }
        }
    
</script>
<?php
$content = ob_get_clean();

// Renderizar layout
renderLayout($content, [
    'title' => 'Cursos Disponíveis',
    'current_page' => 'cursos-disponiveis',
    'user_type' => 'student',
    'breadcrumbs' => [
        ['title' => 'Cursos Disponíveis', 'url' => student_url()]
    ]
]);
?>