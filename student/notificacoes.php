<?php
// Arquivo atualizado automaticamente para o sistema de layout centralizado
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../classes/Notification.php';

require_once __DIR__ . '/../includes/layout.php';

// Verificar permissões
requireLogin();

// Configurar layout
Layout::setTitle('Notificações');
Layout::setCurrentPage('notificacoes');
Layout::setUserType('student');
Layout::addBreadcrumb('Notificações', student_url());

// Adicionar CSS externo


// Adicionar JS externo


// Conteúdo da página
ob_start();
?>
<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../classes/Notification.php';

// Verificar se está logado
requireLogin();

$database = new Database();
$db = $database->getConnection();
$notification = new Notification($db);

$user_id = $_SESSION['user_id'];
$message = '';
$message_type = '';

// Processar ações
if ($_POST) {
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'mark_as_read':
            $notification_id = $_POST['notification_id'] ?? null;
            if ($notification_id) {
                if ($notification->markAsRead($notification_id, $user_id)) {
                    $message = 'Notificação marcada como lida!';
                    $message_type = 'success';
                } else {
                    $message = 'Erro ao marcar notificação como lida.';
                    $message_type = 'danger';
                }
            }
            break;
            
        case 'mark_all_read':
            if ($notification->markAllAsRead($user_id)) {
                $message = 'Todas as notificações foram marcadas como lidas!';
                $message_type = 'success';
            } else {
                $message = 'Erro ao marcar todas as notificações como lidas.';
                $message_type = 'danger';
            }
            break;
            
        case 'delete_notification':
            $notification_id = $_POST['notification_id'] ?? null;
            if ($notification_id) {
                if ($notification->delete($notification_id, $user_id)) {
                    $message = 'Notificação excluída!';
                    $message_type = 'success';
                } else {
                    $message = 'Erro ao excluir notificação.';
                    $message_type = 'danger';
                }
            }
            break;
    }
}

// Obter filtros
$categoria = $_GET['categoria'] ?? 'todas';
$status = $_GET['status'] ?? 'todas';
$search = $_GET['search'] ?? '';

// Obter notificações
$notifications = $notification->getUserNotifications($user_id, 50);
$notifications_data = [];
while ($row = $notifications->fetch(PDO::FETCH_ASSOC)) {
    $notifications_data[] = $row;
}

// Filtrar notificações
$filtered_notifications = $notifications_data;

if ($categoria !== 'todas') {
    $filtered_notifications = array_filter($filtered_notifications, function($n) use ($categoria) {
        return $n['categoria'] === $categoria;
    });
}

if ($status !== 'todas') {
    $filtered_notifications = array_filter($filtered_notifications, function($n) use ($status) {
        return $n['status'] === $status;
    });
}

if ($search) {
    $filtered_notifications = array_filter($filtered_notifications, function($n) use ($search) {
        return stripos($n['titulo'], $search) !== false || stripos($n['mensagem'], $search) !== false;
    });
}

// Obter estatísticas
$stats = $notification->getStats($user_id);
?>

<?php
$page_title = 'Notificações - Plataforma EAD';
$current_page = 'notificacoes';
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
                            <h2>Notificações</h2>
                            <p class="text-muted mb-0">Mantenha-se atualizado com as últimas novidades</p>
                        </div>
                        <div class="d-flex gap-2">
                            <form method="POST" class="d-inline">
                                <input type="hidden" name="action" value="mark_all_read">
                                <button type="submit" class="btn btn-outline-primary" <?php echo $stats['nao_lidas'] == 0 ? 'disabled' : ''; ?>>
                                    <i class="fas fa-check-double me-2"></i>Marcar Todas como Lidas
                                </button>
                            </form>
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

                    <!-- Statistics Cards -->
                    <div class="row mb-4">
                        <div class="col-md-3 mb-3">
                            <div class="stats-card p-4 text-center">
                                <div class="text-primary mb-2">
                                    <i class="fas fa-bell fa-2x"></i>
                                </div>
                                <h3 class="mb-1"><?php echo $stats['total_notificacoes']; ?></h3>
                                <p class="text-muted mb-0">Total de Notificações</p>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="stats-card p-4 text-center">
                                <div class="text-warning mb-2">
                                    <i class="fas fa-exclamation-circle fa-2x"></i>
                                </div>
                                <h3 class="mb-1"><?php echo $stats['nao_lidas']; ?></h3>
                                <p class="text-muted mb-0">Não Lidas</p>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="stats-card p-4 text-center">
                                <div class="text-success mb-2">
                                    <i class="fas fa-check-circle fa-2x"></i>
                                </div>
                                <h3 class="mb-1"><?php echo $stats['lidas']; ?></h3>
                                <p class="text-muted mb-0">Lidas</p>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="stats-card p-4 text-center">
                                <div class="text-danger mb-2">
                                    <i class="fas fa-exclamation-triangle fa-2x"></i>
                                </div>
                                <h3 class="mb-1"><?php echo $stats['alta_prioridade']; ?></h3>
                                <p class="text-muted mb-0">Alta Prioridade</p>
                            </div>
                        </div>
                    </div>

                    <!-- Filters -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <form method="GET" class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label">Categoria</label>
                                    <select class="form-select" name="categoria">
                                        <option value="todas" <?php echo $categoria === 'todas' ? 'selected' : ''; ?>>Todas as Categorias</option>
                                        <option value="sistema" <?php echo $categoria === 'sistema' ? 'selected' : ''; ?>>Sistema</option>
                                        <option value="curso" <?php echo $categoria === 'curso' ? 'selected' : ''; ?>>Curso</option>
                                        <option value="aula" <?php echo $categoria === 'aula' ? 'selected' : ''; ?>>Aula</option>
                                        <option value="matricula" <?php echo $categoria === 'matricula' ? 'selected' : ''; ?>>Matrícula</option>
                                        <option value="certificado" <?php echo $categoria === 'certificado' ? 'selected' : ''; ?>>Certificado</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Status</label>
                                    <select class="form-select" name="status">
                                        <option value="todas" <?php echo $status === 'todas' ? 'selected' : ''; ?>>Todas</option>
                                        <option value="nao_lida" <?php echo $status === 'nao_lida' ? 'selected' : ''; ?>>Não Lidas</option>
                                        <option value="lida" <?php echo $status === 'lida' ? 'selected' : ''; ?>>Lidas</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Buscar</label>
                                    <input type="text" class="form-control" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Buscar notificações...">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">&nbsp;</label>
                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-search me-2"></i>Filtrar
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Notifications List -->
                    <?php if (empty($filtered_notifications)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-bell-slash fa-4x text-muted mb-4"></i>
                            <h4 class="text-muted">Nenhuma notificação encontrada</h4>
                            <p class="text-muted">Você não possui notificações com os filtros selecionados.</p>
                        </div>
                    <?php else: ?>
                        <div class="row">
                            <div class="col-12">
                                <?php foreach ($filtered_notifications as $notif): ?>
                                <div class="notification-card p-3 <?php echo $notif['status'] === 'nao_lida' ? 'unread' : 'read'; ?>">
                                    <div class="d-flex align-items-start">
                                        <div class="notification-icon me-3" style="background-color: <?php echo $notif['cor']; ?>">
                                            <i class="<?php echo $notif['icone']; ?>"></i>
                                        </div>
                                        
                                        <div class="flex-grow-1">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <h6 class="mb-1"><?php echo htmlspecialchars($notif['titulo']); ?></h6>
                                                <div class="d-flex gap-2">
                                                    <span class="priority-badge priority-<?php echo $notif['prioridade']; ?>">
                                                        <?php echo ucfirst($notif['prioridade']); ?>
                                                    </span>
                                                    <span class="category-badge category-<?php echo $notif['categoria']; ?>">
                                                        <?php echo ucfirst($notif['categoria']); ?>
                                                    </span>
                                                </div>
                                            </div>
                                            
                                            <p class="text-muted mb-2"><?php echo htmlspecialchars($notif['mensagem']); ?></p>
                                            
                                            <div class="d-flex justify-content-between align-items-center">
                                                <small class="text-muted">
                                                    <i class="fas fa-clock me-1"></i>
                                                    <?php echo date('d/m/Y H:i', strtotime($notif['data_criacao'])); ?>
                                                </small>
                                                
                                                <div class="d-flex gap-2">
                                                    <?php if ($notif['status'] === 'nao_lida'): ?>
                                                    <form method="POST" class="d-inline">
                                                        <input type="hidden" name="action" value="mark_as_read">
                                                        <input type="hidden" name="notification_id" value="<?php echo $notif['id']; ?>">
                                                        <button type="submit" class="btn btn-outline-success btn-sm">
                                                            <i class="fas fa-check me-1"></i>Marcar como Lida
                                                        </button>
                                                    </form>
                                                    <?php endif; ?>
                                                    
                                                    <?php if ($notif['url_acao']): ?>
                                                    <a href="<?php echo htmlspecialchars($notif['url_acao']); ?>" class="btn btn-primary btn-sm">
                                                        <i class="fas fa-external-link-alt me-1"></i>Acessar
                                                    </a>
                                                    <?php endif; ?>
                                                    
                                                    <form method="POST" class="d-inline">
                                                        <input type="hidden" name="action" value="delete_notification">
                                                        <input type="hidden" name="notification_id" value="<?php echo $notif['id']; ?>">
                                                        <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Tem certeza que deseja excluir esta notificação?')">
                                                            <i class="fas fa-trash me-1"></i>Excluir
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    
    
<?php include '../templates/footer.php'; ?>



<script>

        // Auto-refresh para notificações não lidas
        setInterval(function() {
            if (<?php echo $stats['nao_lidas']; ?> > 0) {
                location.reload();
            }
        }, 30000); // Refresh a cada 30 segundos
    
</script>
<?php
$content = ob_get_clean();

// Renderizar layout
renderLayout($content, [
    'title' => 'Notificações',
    'current_page' => 'notificacoes',
    'user_type' => 'student',
    'breadcrumbs' => [
        ['title' => 'Notificações', 'url' => student_url()]
    ]
]);
?>