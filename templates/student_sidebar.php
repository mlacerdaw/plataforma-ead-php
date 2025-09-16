            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0">
                <div class="sidebar">
                    <div class="p-3">
                        <h4 class="text-white mb-4">
                            <i class="fas fa-graduation-cap me-2"></i>EAD Student
                        </h4>
                        <nav class="nav flex-column">
                            <a class="nav-link <?php echo $current_page === 'dashboard' ? 'active' : ''; ?>" href="<?php echo student_url(); ?>">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </a>
                            <a class="nav-link <?php echo $current_page === 'meus-cursos' ? 'active' : ''; ?>" href="<?php echo student_url('meus-cursos'); ?>">
                                <i class="fas fa-book me-2"></i>Meus Cursos
                            </a>
                            <a class="nav-link <?php echo $current_page === 'cursos-disponiveis' ? 'active' : ''; ?>" href="<?php echo student_url('cursos-disponiveis'); ?>">
                                <i class="fas fa-search me-2"></i>Cursos Disponíveis
                            </a>
                            <a class="nav-link <?php echo $current_page === 'matriculas' ? 'active' : ''; ?>" href="<?php echo student_url('matriculas'); ?>">
                                <i class="fas fa-user-plus me-2"></i>Matrículas
                            </a>
                            <a class="nav-link <?php echo $current_page === 'progresso' ? 'active' : ''; ?>" href="<?php echo student_url('progresso'); ?>">
                                <i class="fas fa-chart-line me-2"></i>Meu Progresso
                            </a>
                            <a class="nav-link <?php echo $current_page === 'certificados' ? 'active' : ''; ?>" href="<?php echo student_url('certificados'); ?>">
                                <i class="fas fa-certificate me-2"></i>Certificados
                            </a>
                            <a class="nav-link <?php echo $current_page === 'notificacoes' ? 'active' : ''; ?>" href="<?php echo student_url('notificacoes'); ?>">
                                <i class="fas fa-bell me-2"></i>Notificações
                                <?php if (isset($notification_count) && $notification_count > 0): ?>
                                <span class="badge bg-danger ms-2"><?php echo $notification_count; ?></span>
                                <?php endif; ?>
                            </a>
                            <a class="nav-link <?php echo $current_page === 'perfil' ? 'active' : ''; ?>" href="<?php echo student_url('perfil'); ?>">
                                <i class="fas fa-user me-2"></i>Meu Perfil
                            </a>
                            <a class="nav-link" href="<?php echo logout_url(); ?>">
                                <i class="fas fa-sign-out-alt me-2"></i>Sair
                            </a>
                        </nav>
                    </div>
                </div>
            </div>
