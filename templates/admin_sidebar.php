            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0">
                <div class="sidebar">
                    <div class="p-3">
                        <h4 class="text-white mb-4">
                            <i class="fas fa-graduation-cap me-2"></i>EAD Admin
                        </h4>
                        <nav class="nav flex-column">
                            <a class="nav-link <?php echo $current_page === 'dashboard' ? 'active' : ''; ?>" href="<?php echo admin_url(); ?>">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </a>
                            <a class="nav-link <?php echo $current_page === 'cursos' ? 'active' : ''; ?>" href="<?php echo admin_url('cursos'); ?>">
                                <i class="fas fa-book me-2"></i>Cursos
                            </a>
                            <a class="nav-link <?php echo $current_page === 'aulas' ? 'active' : ''; ?>" href="<?php echo admin_url('aulas'); ?>">
                                <i class="fas fa-play-circle me-2"></i>Aulas
                            </a>
                            <a class="nav-link <?php echo $current_page === 'quizzes' ? 'active' : ''; ?>" href="<?php echo admin_url('quizzes'); ?>">
                                <i class="fas fa-question-circle me-2"></i>Quizzes
                            </a>
                            <a class="nav-link <?php echo $current_page === 'turmas' ? 'active' : ''; ?>" href="<?php echo admin_url('turmas'); ?>">
                                <i class="fas fa-users me-2"></i>Turmas
                            </a>
                            <a class="nav-link <?php echo $current_page === 'alunos' ? 'active' : ''; ?>" href="<?php echo admin_url('alunos'); ?>">
                                <i class="fas fa-user-graduate me-2"></i>Alunos
                            </a>
                            <a class="nav-link <?php echo $current_page === 'bi-dashboard' ? 'active' : ''; ?>" href="<?php echo admin_url('bi-dashboard'); ?>">
                                <i class="fas fa-chart-line me-2"></i>Dashboard BI
                            </a>
                            <a class="nav-link <?php echo $current_page === 'relatorios' ? 'active' : ''; ?>" href="<?php echo admin_url('relatorios'); ?>">
                                <i class="fas fa-file-chart-line me-2"></i>Relatórios
                            </a>
                            <a class="nav-link <?php echo $current_page === 'agendamento' ? 'active' : ''; ?>" href="<?php echo admin_url('agendamento-relatorios'); ?>">
                                <i class="fas fa-clock me-2"></i>Agendamento
                            </a>
                            <a class="nav-link <?php echo $current_page === 'perfil' ? 'active' : ''; ?>" href="<?php echo admin_url('perfil'); ?>">
                                <i class="fas fa-user me-2"></i>Meu Perfil
                            </a>
                            <a class="nav-link" href="<?php echo logout_url(); ?>">
                                <i class="fas fa-sign-out-alt me-2"></i>Sair
                            </a>
                        </nav>
                    </div>
                </div>
            </div>
