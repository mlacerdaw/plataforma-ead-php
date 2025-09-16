<?php
// Arquivo atualizado automaticamente para o sistema de layout centralizado
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../classes/User.php';

require_once __DIR__ . '/../includes/layout.php';

// Verificar permissões
requireLogin();

// Configurar layout
Layout::setTitle('Meu Perfil');
Layout::setCurrentPage('perfil');
Layout::setUserType('student');
Layout::addBreadcrumb('Meu Perfil', student_url());

// Adicionar CSS externo


// Adicionar JS externo


// Conteúdo da página
ob_start();
?>
<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../classes/User.php';

// Verificar se está logado
requireLogin();

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

$message = '';
$message_type = '';

// Buscar dados do usuário atual
$user->id = $_SESSION['user_id'];
$user->readOne();

// Processar formulário de atualização
if ($_POST) {
    if (isset($_POST['action']) && $_POST['action'] === 'update') {
        $user->id = $_SESSION['user_id'];
        $user->nome = $_POST['nome'];
        $user->email = $_POST['email'];
        
        // Se forneceu nova senha
        if (!empty($_POST['nova_senha'])) {
            if ($_POST['nova_senha'] === $_POST['confirmar_senha']) {
                $user->senha = $_POST['nova_senha'];
            } else {
                $message = 'As senhas não coincidem!';
                $message_type = 'danger';
            }
        }
        
        if (empty($message)) {
            if ($user->update()) {
                $_SESSION['user_name'] = $user->nome;
                $_SESSION['user_email'] = $user->email;
                $message = 'Perfil atualizado com sucesso!';
                $message_type = 'success';
            } else {
                $message = 'Erro ao atualizar perfil!';
                $message_type = 'danger';
            }
        }
    }
}
?>

<?php
$page_title = 'Meu Perfil - Plataforma EAD';
$current_page = 'perfil';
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
                            <h2>Meu Perfil</h2>
                            <p class="text-muted mb-0">Gerencie suas informações pessoais</p>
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

                    <div class="row">
                        <!-- Informações do Perfil -->
                        <div class="col-md-4 mb-4">
                            <div class="profile-card">
                                <div class="card-body p-4 text-center">
                                    <div class="profile-avatar mb-3">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <h4><?php echo htmlspecialchars($user->nome); ?></h4>
                                    <p class="text-muted"><?php echo htmlspecialchars($user->email); ?></p>
                                    <span class="badge bg-info fs-6">
                                        <i class="fas fa-user-graduate me-1"></i><?php echo ucfirst($user->tipo); ?>
                                    </span>
                                    
                                    <hr class="my-4">
                                    
                                    <div class="text-start">
                                        <h6>Informações da Conta</h6>
                                        <p class="small text-muted mb-1">
                                            <i class="fas fa-calendar me-2"></i>
                                            Membro desde: <?php echo date('d/m/Y', strtotime($user->data_criacao)); ?>
                                        </p>
                                        <p class="small text-muted mb-1">
                                            <i class="fas fa-circle me-2 text-success"></i>
                                            Status: <?php echo $user->ativo ? 'Ativo' : 'Inativo'; ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Formulário de Edição -->
                        <div class="col-md-8 mb-4">
                            <div class="profile-card">
                                <div class="card-header bg-transparent border-0 p-3">
                                    <h5 class="mb-0">
                                        <i class="fas fa-edit me-2"></i>Editar Perfil
                                    </h5>
                                </div>
                                <div class="card-body p-4">
                                    <form method="POST">
                                        <input type="hidden" name="action" value="update">
                                        
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="nome" class="form-label">Nome Completo</label>
                                                <input type="text" class="form-control" id="nome" name="nome" 
                                                       value="<?php echo htmlspecialchars($user->nome); ?>" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="email" class="form-label">Email</label>
                                                <input type="email" class="form-control" id="email" name="email" 
                                                       value="<?php echo htmlspecialchars($user->email); ?>" required>
                                            </div>
                                        </div>
                                        
                                        <hr class="my-4">
                                        
                                        <h6 class="mb-3">Alterar Senha (opcional)</h6>
                                        
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="nova_senha" class="form-label">Nova Senha</label>
                                                <input type="password" class="form-control" id="nova_senha" name="nova_senha">
                                                <small class="text-muted">Deixe em branco para manter a senha atual</small>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="confirmar_senha" class="form-label">Confirmar Nova Senha</label>
                                                <input type="password" class="form-control" id="confirmar_senha" name="confirmar_senha">
                                            </div>
                                        </div>
                                        
                                        <div class="d-flex justify-content-end gap-2">
                                            <button type="button" class="btn btn-secondary" onclick="resetForm()">
                                                <i class="fas fa-undo me-2"></i>Cancelar
                                            </button>
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-save me-2"></i>Salvar Alterações
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Estatísticas do Aluno -->
                    <div class="row">
                        <div class="col-12">
                            <div class="profile-card">
                                <div class="card-header bg-transparent border-0 p-3">
                                    <h5 class="mb-0">
                                        <i class="fas fa-chart-bar me-2"></i>Minhas Estatísticas
                                    </h5>
                                </div>
                                <div class="card-body p-4">
                                    <div class="row text-center">
                                        <div class="col-md-3 mb-3">
                                            <div class="border rounded p-3">
                                                <i class="fas fa-book fa-2x text-primary mb-2"></i>
                                                <h4>2</h4>
                                                <small class="text-muted">Cursos Matriculados</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <div class="border rounded p-3">
                                                <i class="fas fa-play-circle fa-2x text-success mb-2"></i>
                                                <h4>12</h4>
                                                <small class="text-muted">Aulas Assistidas</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <div class="border rounded p-3">
                                                <i class="fas fa-clock fa-2x text-warning mb-2"></i>
                                                <h4>8h</h4>
                                                <small class="text-muted">Horas Estudadas</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <div class="border rounded p-3">
                                                <i class="fas fa-certificate fa-2x text-info mb-2"></i>
                                                <h4>0</h4>
                                                <small class="text-muted">Certificados</small>
                                            </div>
                                        </div>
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

        function resetForm() {
            document.querySelector('form').reset();
        }
    
</script>
<?php
$content = ob_get_clean();

// Renderizar layout
renderLayout($content, [
    'title' => 'Meu Perfil',
    'current_page' => 'perfil',
    'user_type' => 'student',
    'breadcrumbs' => [
        ['title' => 'Meu Perfil', 'url' => student_url()]
    ]
]);
?>