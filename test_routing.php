<?php
/**
 * TESTE DE ROTEAMENTO - PLATAFORMA EAD
 * Teste sem dependência do .htaccess
 */

require_once 'includes/url_helper_simple.php';

echo "<h1>🔧 Teste de Roteamento - Plataforma EAD</h1>";

echo "<h2>📊 Informações da Requisição</h2>";
echo "<ul>";
echo "<li><strong>REQUEST_URI:</strong> " . $_SERVER['REQUEST_URI'] . "</li>";
echo "<li><strong>SCRIPT_NAME:</strong> " . $_SERVER['SCRIPT_NAME'] . "</li>";
echo "<li><strong>QUERY_STRING:</strong> " . ($_SERVER['QUERY_STRING'] ?: 'Nenhuma') . "</li>";
echo "<li><strong>HTTP_HOST:</strong> " . $_SERVER['HTTP_HOST'] . "</li>";
echo "<li><strong>REQUEST_SCHEME:</strong> " . $_SERVER['REQUEST_SCHEME'] . "</li>";
echo "</ul>";

echo "<h2>🌐 URLs Geradas</h2>";
echo "<h3>URLs Básicas</h3>";
echo "<ul>";
echo "<li><code>url('/')</code> = <a href='" . url('/') . "'>" . url('/') . "</a></li>";
echo "<li><code>url('/login')</code> = <a href='" . url('/login') . "'>" . url('/login') . "</a></li>";
echo "<li><code>url('/logout')</code> = <a href='" . url('/logout') . "'>" . url('/logout') . "</a></li>";
echo "</ul>";

echo "<h3>URLs do Admin</h3>";
echo "<ul>";
echo "<li><code>admin_url()</code> = <a href='" . admin_url() . "'>" . admin_url() . "</a></li>";
echo "<li><code>admin_url('cursos')</code> = <a href='" . admin_url('cursos') . "'>" . admin_url('cursos') . "</a></li>";
echo "<li><code>admin_url('aulas')</code> = <a href='" . admin_url('aulas') . "'>" . admin_url('aulas') . "</a></li>";
echo "<li><code>admin_url('quizzes')</code> = <a href='" . admin_url('quizzes') . "'>" . admin_url('quizzes') . "</a></li>";
echo "<li><code>admin_url('turmas')</code> = <a href='" . admin_url('turmas') . "'>" . admin_url('turmas') . "</a></li>";
echo "<li><code>admin_url('alunos')</code> = <a href='" . admin_url('alunos') . "'>" . admin_url('alunos') . "</a></li>";
echo "<li><code>admin_url('perfil')</code> = <a href='" . admin_url('perfil') . "'>" . admin_url('perfil') . "</a></li>";
echo "</ul>";

echo "<h3>URLs do Aluno</h3>";
echo "<ul>";
echo "<li><code>student_url()</code> = <a href='" . student_url() . "'>" . student_url() . "</a></li>";
echo "<li><code>student_url('meus-cursos')</code> = <a href='" . student_url('meus-cursos') . "'>" . student_url('meus-cursos') . "</a></li>";
echo "<li><code>student_url('cursos')</code> = <a href='" . student_url('cursos') . "'>" . student_url('cursos') . "</a></li>";
echo "<li><code>student_url('matriculas')</code> = <a href='" . student_url('matriculas') . "'>" . student_url('matriculas') . "</a></li>";
echo "<li><code>student_url('progresso')</code> = <a href='" . student_url('progresso') . "'>" . student_url('progresso') . "</a></li>";
echo "<li><code>student_url('certificados')</code> = <a href='" . student_url('certificados') . "'>" . student_url('certificados') . "</a></li>";
echo "<li><code>student_url('notificacoes')</code> = <a href='" . student_url('notificacoes') . "'>" . student_url('notificacoes') . "</a></li>";
echo "<li><code>student_url('perfil')</code> = <a href='" . student_url('perfil') . "'>" . student_url('perfil') . "</a></li>";
echo "</ul>";

echo "<h2>🔍 Teste de Arquivos</h2>";
echo "<h3>Arquivos PHP Disponíveis</h3>";
echo "<ul>";
$php_files = glob('*.php');
foreach ($php_files as $file) {
    if ($file !== 'test_routing.php') {
        echo "<li><a href='$file'>$file</a></li>";
    }
}
echo "</ul>";

echo "<h3>Arquivos do Admin</h3>";
echo "<ul>";
$admin_files = glob('admin/*.php');
foreach ($admin_files as $file) {
    echo "<li><a href='$file'>$file</a></li>";
}
echo "</ul>";

echo "<h3>Arquivos do Aluno</h3>";
echo "<ul>";
$student_files = glob('student/*.php');
foreach ($student_files as $file) {
    echo "<li><a href='$file'>$file</a></li>";
}
echo "</ul>";

echo "<h2>🛠️ Diagnóstico</h2>";
echo "<h3>Verificação do .htaccess</h3>";
if (file_exists('.htaccess')) {
    echo "<p>✅ Arquivo .htaccess encontrado</p>";
    echo "<p><strong>Tamanho:</strong> " . filesize('.htaccess') . " bytes</p>";
    
    // Verificar se mod_rewrite está habilitado
    if (function_exists('apache_get_modules')) {
        $modules = apache_get_modules();
        if (in_array('mod_rewrite', $modules)) {
            echo "<p>✅ mod_rewrite está habilitado</p>";
        } else {
            echo "<p>❌ mod_rewrite NÃO está habilitado</p>";
        }
    } else {
        echo "<p>⚠️ Não foi possível verificar mod_rewrite</p>";
    }
} else {
    echo "<p>❌ Arquivo .htaccess não encontrado</p>";
}

echo "<h3>Teste de Redirecionamento</h3>";
echo "<p>Teste estas URLs para verificar se o .htaccess está funcionando:</p>";
echo "<ul>";
echo "<li><a href='/admin' target='_blank'>/admin</a> (deve redirecionar para admin/dashboard.php)</li>";
echo "<li><a href='/aluno' target='_blank'>/aluno</a> (deve redirecionar para student/dashboard.php)</li>";
echo "<li><a href='/login' target='_blank'>/login</a> (deve redirecionar para login.php)</li>";
echo "</ul>";

echo "<h2>📋 Soluções Possíveis</h2>";
echo "<ol>";
echo "<li><strong>Se mod_rewrite não estiver habilitado:</strong> Habilite no servidor Apache</li>";
echo "<li><strong>Se o .htaccess não estiver sendo processado:</strong> Verifique as configurações do Apache</li>";
echo "<li><strong>Se as URLs não funcionarem:</strong> Use os links diretos para os arquivos PHP</li>";
echo "<li><strong>Para desenvolvimento local:</strong> Use um servidor local como XAMPP, WAMP ou MAMP</li>";
echo "</ol>";

echo "<h2>🚀 Próximos Passos</h2>";
echo "<ol>";
echo "<li>Teste os links acima</li>";
echo "<li>Verifique se o servidor suporta mod_rewrite</li>";
echo "<li>Configure o servidor se necessário</li>";
echo "<li>Use os links diretos se o .htaccess não funcionar</li>";
echo "</ol>";
?>
