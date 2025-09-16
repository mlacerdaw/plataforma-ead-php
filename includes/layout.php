<?php
/**
 * SISTEMA DE LAYOUT CENTRALIZADO - PLATAFORMA EAD
 * Similar ao React - Componentes reutilizáveis
 */

require_once __DIR__ . '/url_helper.php';

class Layout {
    private static $page_title = 'Plataforma EAD';
    private static $current_page = '';
    private static $user_type = '';
    private static $additional_css = [];
    private static $additional_js = [];
    private static $inline_js = '';
    private static $content = '';
    private static $breadcrumbs = [];
    private static $notifications = [];

    /**
     * Define o título da página
     */
    public static function setTitle($title) {
        self::$page_title = $title;
    }

    /**
     * Define a página atual para highlight do menu
     */
    public static function setCurrentPage($page) {
        self::$current_page = $page;
    }

    /**
     * Define o tipo de usuário (admin/student)
     */
    public static function setUserType($type) {
        self::$user_type = $type;
    }

    /**
     * Adiciona CSS adicional
     */
    public static function addCSS($css) {
        self::$additional_css[] = $css;
    }

    /**
     * Adiciona JS adicional
     */
    public static function addJS($js) {
        self::$additional_js[] = $js;
    }

    /**
     * Adiciona JS inline
     */
    public static function addInlineJS($js) {
        self::$inline_js .= $js;
    }

    /**
     * Define o conteúdo da página
     */
    public static function setContent($content) {
        self::$content = $content;
    }

    /**
     * Adiciona breadcrumbs
     */
    public static function addBreadcrumb($title, $url = null) {
        self::$breadcrumbs[] = ['title' => $title, 'url' => $url];
    }

    /**
     * Adiciona notificação
     */
    public static function addNotification($type, $title, $message) {
        self::$notifications[] = [
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'time' => date('H:i')
        ];
    }

    /**
     * Renderiza o layout completo
     */
    public static function render() {
        // Determinar qual sidebar usar
        $sidebar_template = self::$user_type === 'admin' ? 'admin_sidebar' : 'student_sidebar';
        
        // Definir variáveis para o template
        $page_title = self::$page_title;
        $additional_css = self::$additional_css;
        $additional_js = self::$additional_js;
        $inline_js = self::$inline_js;
        
        // Incluir header
        include __DIR__ . '/../templates/header.php';
        
        // Renderizar layout baseado no tipo de usuário
        if (self::$user_type === 'admin') {
            self::renderAdminLayout($sidebar_template);
        } else {
            self::renderStudentLayout($sidebar_template);
        }
        
        // Incluir footer
        include __DIR__ . '/../templates/footer.php';
    }

    /**
     * Renderiza layout do admin
     */
    private static function renderAdminLayout($sidebar_template) {
        ?>
        <div class="main-layout">
            <!-- Sidebar -->
            <div class="sidebar">
                <div class="sidebar-header">
                    <h4 class="sidebar-brand">
                        <i class="fas fa-graduation-cap"></i>EAD Admin
                    </h4>
                </div>
                <nav class="sidebar-nav">
                    <a class="nav-link <?php echo self::$current_page === 'dashboard' ? 'active' : ''; ?>" href="<?php echo admin_url(); ?>">
                        <i class="fas fa-tachometer-alt"></i>Dashboard
                    </a>
                    <a class="nav-link <?php echo self::$current_page === 'cursos' ? 'active' : ''; ?>" href="<?php echo admin_url('cursos'); ?>">
                        <i class="fas fa-book"></i>Cursos
                    </a>
                    <a class="nav-link <?php echo self::$current_page === 'aulas' ? 'active' : ''; ?>" href="<?php echo admin_url('aulas'); ?>">
                        <i class="fas fa-play-circle"></i>Aulas
                    </a>
                    <a class="nav-link <?php echo self::$current_page === 'quizzes' ? 'active' : ''; ?>" href="<?php echo admin_url('quizzes'); ?>">
                        <i class="fas fa-question-circle"></i>Quizzes
                    </a>
                    <a class="nav-link <?php echo self::$current_page === 'turmas' ? 'active' : ''; ?>" href="<?php echo admin_url('turmas'); ?>">
                        <i class="fas fa-users"></i>Turmas
                    </a>
                    <a class="nav-link <?php echo self::$current_page === 'alunos' ? 'active' : ''; ?>" href="<?php echo admin_url('alunos'); ?>">
                        <i class="fas fa-user-graduate"></i>Alunos
                    </a>
                    <a class="nav-link <?php echo self::$current_page === 'bi-dashboard' ? 'active' : ''; ?>" href="<?php echo admin_url('bi-dashboard'); ?>">
                        <i class="fas fa-chart-line"></i>Dashboard BI
                    </a>
                    <a class="nav-link <?php echo self::$current_page === 'relatorios' ? 'active' : ''; ?>" href="<?php echo admin_url('relatorios'); ?>">
                        <i class="fas fa-file-chart-line"></i>Relatórios
                    </a>
                    <a class="nav-link <?php echo self::$current_page === 'agendamento' ? 'active' : ''; ?>" href="<?php echo admin_url('agendamento-relatorios'); ?>">
                        <i class="fas fa-clock"></i>Agendamento
                    </a>
                    <a class="nav-link <?php echo self::$current_page === 'perfil' ? 'active' : ''; ?>" href="<?php echo admin_url('perfil'); ?>">
                        <i class="fas fa-user"></i>Meu Perfil
                    </a>
                    <a class="nav-link" href="<?php echo logout_url(); ?>">
                        <i class="fas fa-sign-out-alt"></i>Sair
                    </a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="main-content">
                <?php self::renderContentHeader(); ?>
                <div class="content-body">
                    <?php echo self::$content; ?>
                </div>
            </div>
        </div>
        <?php
    }

    /**
     * Renderiza layout do aluno
     */
    private static function renderStudentLayout($sidebar_template) {
        ?>
        <div class="main-layout">
            <!-- Sidebar -->
            <div class="sidebar">
                <div class="sidebar-header">
                    <h4 class="sidebar-brand">
                        <i class="fas fa-graduation-cap"></i>EAD Student
                    </h4>
                </div>
                <nav class="sidebar-nav">
                    <a class="nav-link <?php echo self::$current_page === 'dashboard' ? 'active' : ''; ?>" href="<?php echo student_url(); ?>">
                        <i class="fas fa-tachometer-alt"></i>Dashboard
                    </a>
                    <a class="nav-link <?php echo self::$current_page === 'meus-cursos' ? 'active' : ''; ?>" href="<?php echo student_url('meus-cursos'); ?>">
                        <i class="fas fa-book"></i>Meus Cursos
                    </a>
                    <a class="nav-link <?php echo self::$current_page === 'cursos-disponiveis' ? 'active' : ''; ?>" href="<?php echo student_url('cursos-disponiveis'); ?>">
                        <i class="fas fa-search"></i>Cursos Disponíveis
                    </a>
                    <a class="nav-link <?php echo self::$current_page === 'matriculas' ? 'active' : ''; ?>" href="<?php echo student_url('matriculas'); ?>">
                        <i class="fas fa-user-plus"></i>Matrículas
                    </a>
                    <a class="nav-link <?php echo self::$current_page === 'progresso' ? 'active' : ''; ?>" href="<?php echo student_url('progresso'); ?>">
                        <i class="fas fa-chart-line"></i>Meu Progresso
                    </a>
                    <a class="nav-link <?php echo self::$current_page === 'certificados' ? 'active' : ''; ?>" href="<?php echo student_url('certificados'); ?>">
                        <i class="fas fa-certificate"></i>Certificados
                    </a>
                    <a class="nav-link <?php echo self::$current_page === 'notificacoes' ? 'active' : ''; ?>" href="<?php echo student_url('notificacoes'); ?>">
                        <i class="fas fa-bell"></i>Notificações
                        <?php if (count(self::$notifications) > 0): ?>
                        <span class="badge bg-danger ms-2"><?php echo count(self::$notifications); ?></span>
                        <?php endif; ?>
                    </a>
                    <a class="nav-link <?php echo self::$current_page === 'perfil' ? 'active' : ''; ?>" href="<?php echo student_url('perfil'); ?>">
                        <i class="fas fa-user"></i>Meu Perfil
                    </a>
                    <a class="nav-link" href="<?php echo logout_url(); ?>">
                        <i class="fas fa-sign-out-alt"></i>Sair
                    </a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="main-content">
                <?php self::renderContentHeader(); ?>
                <div class="content-body">
                    <?php echo self::$content; ?>
                </div>
            </div>
        </div>
        <?php
    }

    /**
     * Renderiza o cabeçalho do conteúdo
     */
    private static function renderContentHeader() {
        ?>
        <div class="content-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="text-gradient"><?php echo self::$page_title; ?></h2>
                    <?php if (!empty(self::$breadcrumbs)): ?>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <?php foreach (self::$breadcrumbs as $index => $breadcrumb): ?>
                                <?php if ($index === count(self::$breadcrumbs) - 1): ?>
                                    <li class="breadcrumb-item active" aria-current="page">
                                        <?php echo $breadcrumb['title']; ?>
                                    </li>
                                <?php else: ?>
                                    <li class="breadcrumb-item">
                                        <?php if ($breadcrumb['url']): ?>
                                            <a href="<?php echo $breadcrumb['url']; ?>"><?php echo $breadcrumb['title']; ?></a>
                                        <?php else: ?>
                                            <?php echo $breadcrumb['title']; ?>
                                        <?php endif; ?>
                                    </li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </ol>
                    </nav>
                    <?php endif; ?>
                </div>
                <div>
                    <span class="badge bg-<?php echo self::$user_type === 'admin' ? 'success' : 'info'; ?> fs-6">
                        <i class="fas fa-<?php echo self::$user_type === 'admin' ? 'crown' : 'user-graduate'; ?> me-1"></i>
                        <?php echo self::$user_type === 'admin' ? 'Administrador' : 'Aluno'; ?>
                    </span>
                </div>
            </div>
        </div>
        <?php
    }

    /**
     * Renderiza notificações
     */
    public static function renderNotifications() {
        if (empty(self::$notifications)) return;
        
        ?>
        <div class="notifications-container">
            <?php foreach (self::$notifications as $notification): ?>
            <div class="alert alert-<?php echo $notification['type']; ?> alert-dismissible fade show" role="alert">
                <i class="fas fa-<?php echo $notification['type'] === 'success' ? 'check-circle' : ($notification['type'] === 'warning' ? 'exclamation-triangle' : 'info-circle'); ?> me-2"></i>
                <strong><?php echo $notification['title']; ?></strong> <?php echo $notification['message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endforeach; ?>
        </div>
        <?php
    }

    /**
     * Reset do layout (para nova página)
     */
    public static function reset() {
        self::$page_title = 'Plataforma EAD';
        self::$current_page = '';
        self::$user_type = '';
        self::$additional_css = [];
        self::$additional_js = [];
        self::$inline_js = '';
        self::$content = '';
        self::$breadcrumbs = [];
        self::$notifications = [];
    }
}

/**
 * Função helper para renderizar layout
 */
function renderLayout($content, $options = []) {
    // Aplicar opções
    if (isset($options['title'])) Layout::setTitle($options['title']);
    if (isset($options['current_page'])) Layout::setCurrentPage($options['current_page']);
    if (isset($options['user_type'])) Layout::setUserType($options['user_type']);
    if (isset($options['css'])) {
        foreach ($options['css'] as $css) {
            Layout::addCSS($css);
        }
    }
    if (isset($options['js'])) {
        foreach ($options['js'] as $js) {
            Layout::addJS($js);
        }
    }
    if (isset($options['inline_js'])) Layout::addInlineJS($options['inline_js']);
    if (isset($options['breadcrumbs'])) {
        foreach ($options['breadcrumbs'] as $breadcrumb) {
            Layout::addBreadcrumb($breadcrumb['title'], $breadcrumb['url'] ?? null);
        }
    }
    
    // Definir conteúdo e renderizar
    Layout::setContent($content);
    Layout::render();
}
?>
