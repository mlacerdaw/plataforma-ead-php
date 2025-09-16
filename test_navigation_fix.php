<?php
/**
 * SCRIPT DE TESTE - NAVEGAÇÃO E URLs
 * Testa se todas as URLs estão sendo geradas corretamente
 */

require_once __DIR__ . '/includes/url_helper.php';

echo "<h1>Teste de Navegação e URLs - Plataforma EAD</h1>\n";
echo "<hr>\n";

// Testar URLs do Admin
echo "<h2>URLs do Admin</h2>\n";
echo "<ul>\n";
echo "<li>Dashboard: " . admin_url() . "</li>\n";
echo "<li>Cursos: " . admin_url('cursos') . "</li>\n";
echo "<li>Aulas: " . admin_url('aulas') . "</li>\n";
echo "<li>Quizzes: " . admin_url('quizzes') . "</li>\n";
echo "<li>Turmas: " . admin_url('turmas') . "</li>\n";
echo "<li>Alunos: " . admin_url('alunos') . "</li>\n";
echo "<li>Dashboard BI: " . admin_url('bi-dashboard') . "</li>\n";
echo "<li>Relatórios: " . admin_url('relatorios') . "</li>\n";
echo "<li>Agendamento: " . admin_url('agendamento-relatorios') . "</li>\n";
echo "<li>Perfil: " . admin_url('perfil') . "</li>\n";
echo "</ul>\n";

// Testar URLs do Student
echo "<h2>URLs do Student</h2>\n";
echo "<ul>\n";
echo "<li>Dashboard: " . student_url() . "</li>\n";
echo "<li>Meus Cursos: " . student_url('meus-cursos') . "</li>\n";
echo "<li>Cursos Disponíveis: " . student_url('cursos-disponiveis') . "</li>\n";
echo "<li>Matrículas: " . student_url('matriculas') . "</li>\n";
echo "<li>Progresso: " . student_url('progresso') . "</li>\n";
echo "<li>Certificados: " . student_url('certificados') . "</li>\n";
echo "<li>Notificações: " . student_url('notificacoes') . "</li>\n";
echo "<li>Perfil: " . student_url('perfil') . "</li>\n";
echo "</ul>\n";

// Testar URLs Gerais
echo "<h2>URLs Gerais</h2>\n";
echo "<ul>\n";
echo "<li>Home: " . home_url() . "</li>\n";
echo "<li>Login: " . login_url() . "</li>\n";
echo "<li>Logout: " . logout_url() . "</li>\n";
echo "</ul>\n";

// Verificar se arquivos existem
echo "<h2>Verificação de Arquivos</h2>\n";
$admin_files = [
    'dashboard.php',
    'cursos.php', 
    'aulas.php',
    'quizzes.php',
    'turmas.php',
    'alunos.php',
    'bi-dashboard.php',
    'relatorios.php',
    'agendamento-relatorios.php',
    'perfil.php'
];

$student_files = [
    'dashboard.php',
    'meus-cursos.php',
    'cursos-disponiveis.php', 
    'matriculas.php',
    'progresso.php',
    'certificados.php',
    'notificacoes.php',
    'perfil.php'
];

echo "<h3>Arquivos Admin</h3>\n";
echo "<ul>\n";
foreach ($admin_files as $file) {
    $path = __DIR__ . "/admin/$file";
    $status = file_exists($path) ? "✅ Existe" : "❌ Não existe";
    echo "<li>$file: $status</li>\n";
}
echo "</ul>\n";

echo "<h3>Arquivos Student</h3>\n";
echo "<ul>\n";
foreach ($student_files as $file) {
    $path = __DIR__ . "/student/$file";
    $status = file_exists($path) ? "✅ Existe" : "❌ Não existe";
    echo "<li>$file: $status</li>\n";
}
echo "</ul>\n";

// Testar função url() com diferentes parâmetros
echo "<h2>Teste da Função url()</h2>\n";
echo "<ul>\n";
echo "<li>url('/admin/dashboard'): " . url('/admin/dashboard') . "</li>\n";
echo "<li>url('/admin/dashboard.php'): " . url('/admin/dashboard.php') . "</li>\n";
echo "<li>url('/student/meus-cursos'): " . url('/student/meus-cursos') . "</li>\n";
echo "<li>url('/student/meus-cursos.php'): " . url('/student/meus-cursos.php') . "</li>\n";
echo "<li>url('/assets/css/modern-theme.css'): " . url('/assets/css/modern-theme.css') . "</li>\n";
echo "</ul>\n";

echo "<hr>\n";
echo "<p><strong>Teste concluído!</strong> Verifique se todas as URLs estão corretas e se todos os arquivos existem.</p>\n";
?>