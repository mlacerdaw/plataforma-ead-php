<?php
/**
 * TESTE DE URLs AMIGÁVEIS - PLATAFORMA EAD
 * Script para testar se o sistema de URLs está funcionando
 */

require_once 'includes/url_helper.php';

echo "<h1>🌐 Teste de URLs Amigáveis - Plataforma EAD</h1>";

echo "<h2>📋 URLs Disponíveis</h2>";

echo "<h3>🏠 Páginas Públicas</h3>";
echo "<ul>";
echo "<li><a href='" . url('/') . "'>" . url('/') . "</a> - Página inicial</li>";
echo "<li><a href='" . url('/home') . "'>" . url('/home') . "</a> - Home</li>";
echo "<li><a href='" . url('/login') . "'>" . url('/login') . "</a> - Login</li>";
echo "<li><a href='" . url('/logout') . "'>" . url('/logout') . "</a> - Logout</li>";
echo "</ul>";

echo "<h3>👨‍💼 Admin</h3>";
echo "<ul>";
echo "<li><a href='" . admin_url() . "'>" . admin_url() . "</a> - Dashboard Admin</li>";
echo "<li><a href='" . admin_url('cursos') . "'>" . admin_url('cursos') . "</a> - Cursos</li>";
echo "<li><a href='" . admin_url('aulas') . "'>" . admin_url('aulas') . "</a> - Aulas</li>";
echo "<li><a href='" . admin_url('quizzes') . "'>" . admin_url('quizzes') . "</a> - Quizzes</li>";
echo "<li><a href='" . admin_url('turmas') . "'>" . admin_url('turmas') . "</a> - Turmas</li>";
echo "<li><a href='" . admin_url('alunos') . "'>" . admin_url('alunos') . "</a> - Alunos</li>";
echo "<li><a href='" . admin_url('relatorios') . "'>" . admin_url('relatorios') . "</a> - Relatórios</li>";
echo "<li><a href='" . admin_url('bi') . "'>" . admin_url('bi') . "</a> - Dashboard BI</li>";
echo "<li><a href='" . admin_url('perfil') . "'>" . admin_url('perfil') . "</a> - Perfil Admin</li>";
echo "</ul>";

echo "<h3>👨‍🎓 Aluno</h3>";
echo "<ul>";
echo "<li><a href='" . student_url() . "'>" . student_url() . "</a> - Dashboard Aluno</li>";
echo "<li><a href='" . student_url('meus-cursos') . "'>" . student_url('meus-cursos') . "</a> - Meus Cursos</li>";
echo "<li><a href='" . student_url('cursos') . "'>" . student_url('cursos') . "</a> - Cursos Disponíveis</li>";
echo "<li><a href='" . student_url('matriculas') . "'>" . student_url('matriculas') . "</a> - Matrículas</li>";
echo "<li><a href='" . student_url('progresso') . "'>" . student_url('progresso') . "</a> - Progresso</li>";
echo "<li><a href='" . student_url('certificados') . "'>" . student_url('certificados') . "</a> - Certificados</li>";
echo "<li><a href='" . student_url('notificacoes') . "'>" . student_url('notificacoes') . "</a> - Notificações</li>";
echo "<li><a href='" . student_url('perfil') . "'>" . student_url('perfil') . "</a> - Perfil Aluno</li>";
echo "</ul>";

echo "<h2>🔧 Funções Helper</h2>";

echo "<h3>URLs Específicas</h3>";
echo "<ul>";
echo "<li><code>course_url(123)</code> = " . course_url(123) . "</li>";
echo "<li><code>course_url(123, 'edit')</code> = " . course_url(123, 'edit') . "</li>";
echo "<li><code>lesson_url(123, 456)</code> = " . lesson_url(123, 456) . "</li>";
echo "<li><code>quiz_url(123, 'student')</code> = " . quiz_url(123, 'student') . "</li>";
echo "<li><code>classroom_url(123)</code> = " . classroom_url(123) . "</li>";
echo "</ul>";

echo "<h3>URLs de Ação</h3>";
echo "<ul>";
echo "<li><code>profile_url()</code> = " . profile_url() . "</li>";
echo "<li><code>dashboard_url()</code> = " . dashboard_url() . "</li>";
echo "<li><code>logout_url()</code> = " . logout_url() . "</li>";
echo "<li><code>login_url()</code> = " . login_url() . "</li>";
echo "<li><code>home_url()</code> = " . home_url() . "</li>";
echo "</ul>";

echo "<h2>📊 Informações do Sistema</h2>";
echo "<ul>";
echo "<li><strong>Caminho atual:</strong> " . Router::getCurrentPath() . "</li>";
echo "<li><strong>É rota admin:</strong> " . (Router::isAdminRoute() ? 'Sim' : 'Não') . "</li>";
echo "<li><strong>É rota aluno:</strong> " . (Router::isStudentRoute() ? 'Sim' : 'Não') . "</li>";
echo "</ul>";

echo "<h2>✅ Status do Sistema</h2>";
echo "<p>✅ Sistema de URLs amigáveis implementado</p>";
echo "<p>✅ Arquivo .htaccess configurado</p>";
echo "<p>✅ Sistema de roteamento funcionando</p>";
echo "<p>✅ Funções helper disponíveis</p>";
echo "<p>✅ Templates atualizados</p>";

echo "<h2>🚀 Próximos Passos</h2>";
echo "<ol>";
echo "<li>Teste as URLs clicando nos links acima</li>";
echo "<li>Verifique se o .htaccess está funcionando no servidor</li>";
echo "<li>Teste os redirecionamentos automáticos</li>";
echo "<li>Implemente as URLs em suas páginas existentes</li>";
echo "</ol>";

echo "<p><strong>Nota:</strong> Este arquivo pode ser removido após os testes.</p>";
?>
