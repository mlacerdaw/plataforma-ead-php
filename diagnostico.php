<?php
/**
 * DIAGNÓSTICO - PLATAFORMA EAD
 * Identifica problemas com URLs amigáveis
 */

echo "<h1>🔍 Diagnóstico - Plataforma EAD</h1>";

echo "<h2>📊 Informações do Servidor</h2>";
echo "<table class='table table-striped'>";
echo "<tr><th>Propriedade</th><th>Valor</th></tr>";
echo "<tr><td>PHP Version</td><td>" . phpversion() . "</td></tr>";
echo "<tr><td>Server Software</td><td>" . ($_SERVER['SERVER_SOFTWARE'] ?? 'N/A') . "</td></tr>";
echo "<tr><td>Document Root</td><td>" . ($_SERVER['DOCUMENT_ROOT'] ?? 'N/A') . "</td></tr>";
echo "<tr><td>Script Name</td><td>" . ($_SERVER['SCRIPT_NAME'] ?? 'N/A') . "</td></tr>";
echo "<tr><td>Request URI</td><td>" . ($_SERVER['REQUEST_URI'] ?? 'N/A') . "</td></tr>";
echo "<tr><td>Query String</td><td>" . ($_SERVER['QUERY_STRING'] ?? 'Nenhuma') . "</td></tr>";
echo "<tr><td>HTTP Host</td><td>" . ($_SERVER['HTTP_HOST'] ?? 'N/A') . "</td></tr>";
echo "<tr><td>Request Scheme</td><td>" . ($_SERVER['REQUEST_SCHEME'] ?? 'N/A') . "</td></tr>";
echo "</table>";

echo "<h2>🔧 Verificação do .htaccess</h2>";
if (file_exists('.htaccess')) {
    echo "<p>✅ Arquivo .htaccess encontrado</p>";
    echo "<p><strong>Tamanho:</strong> " . filesize('.htaccess') . " bytes</p>";
    echo "<p><strong>Última modificação:</strong> " . date('d/m/Y H:i:s', filemtime('.htaccess')) . "</p>";
    
    // Verificar se mod_rewrite está habilitado
    if (function_exists('apache_get_modules')) {
        $modules = apache_get_modules();
        if (in_array('mod_rewrite', $modules)) {
            echo "<p>✅ mod_rewrite está habilitado</p>";
        } else {
            echo "<p>❌ mod_rewrite NÃO está habilitado</p>";
            echo "<p><strong>Solução:</strong> Habilite mod_rewrite no Apache</p>";
        }
    } else {
        echo "<p>⚠️ Não foi possível verificar mod_rewrite (não é Apache ou função não disponível)</p>";
    }
    
    // Verificar se o .htaccess está sendo processado
    if (isset($_SERVER['REDIRECT_STATUS']) && $_SERVER['REDIRECT_STATUS'] === '200') {
        echo "<p>✅ .htaccess está sendo processado</p>";
    } else {
        echo "<p>⚠️ .htaccess pode não estar sendo processado</p>";
    }
} else {
    echo "<p>❌ Arquivo .htaccess não encontrado</p>";
}

echo "<h2>📁 Verificação de Arquivos</h2>";
echo "<h3>Arquivos PHP na Raiz</h3>";
$root_files = glob('*.php');
echo "<ul>";
foreach ($root_files as $file) {
    echo "<li><a href='$file'>$file</a></li>";
}
echo "</ul>";

echo "<h3>Arquivos do Admin</h3>";
$admin_files = glob('admin/*.php');
echo "<ul>";
foreach ($admin_files as $file) {
    echo "<li><a href='$file'>$file</a></li>";
}
echo "</ul>";

echo "<h3>Arquivos do Aluno</h3>";
$student_files = glob('student/*.php');
echo "<ul>";
foreach ($student_files as $file) {
    echo "<li><a href='$file'>$file</a></li>";
}
echo "</ul>";

echo "<h2>🌐 Teste de URLs</h2>";
echo "<h3>URLs Diretas (sempre funcionam)</h3>";
echo "<ul>";
echo "<li><a href='login.php'>login.php</a></li>";
echo "<li><a href='admin/dashboard.php'>admin/dashboard.php</a></li>";
echo "<li><a href='student/dashboard.php'>student/dashboard.php</a></li>";
echo "</ul>";

echo "<h3>URLs Amigáveis (teste se .htaccess funciona)</h3>";
echo "<ul>";
echo "<li><a href='/login' target='_blank'>/login</a></li>";
echo "<li><a href='/admin' target='_blank'>/admin</a></li>";
echo "<li><a href='/aluno' target='_blank'>/aluno</a></li>";
echo "</ul>";

echo "<h2>🛠️ Soluções</h2>";
echo "<h3>Se mod_rewrite não estiver habilitado:</h3>";
echo "<ol>";
echo "<li><strong>XAMPP/WAMP:</strong> Habilite mod_rewrite no painel de controle</li>";
echo "<li><strong>Apache manual:</strong> Descomente a linha <code>LoadModule rewrite_module modules/mod_rewrite.so</code> no httpd.conf</li>";
echo "<li><strong>Ubuntu/Debian:</strong> <code>sudo a2enmod rewrite</code> e reinicie o Apache</li>";
echo "</ol>";

echo "<h3>Se o .htaccess não estiver sendo processado:</h3>";
echo "<ol>";
echo "<li>Verifique se <code>AllowOverride All</code> está configurado no Apache</li>";
echo "<li>Verifique se o diretório tem permissões corretas</li>";
echo "<li>Teste com um .htaccess simples primeiro</li>";
echo "</ol>";

echo "<h3>Alternativa sem .htaccess:</h3>";
echo "<p>Use o arquivo <code>index.php</code> que implementa roteamento manual:</p>";
echo "<ul>";
echo "<li><a href='index.php'>index.php</a> - Página inicial com roteamento</li>";
echo "</ul>";

echo "<h2>📋 Status do Sistema</h2>";
$status = [];

// Verificar .htaccess
$status['htaccess'] = file_exists('.htaccess');

// Verificar mod_rewrite
$status['mod_rewrite'] = function_exists('apache_get_modules') ? in_array('mod_rewrite', apache_get_modules()) : false;

// Verificar arquivos principais
$status['index'] = file_exists('index.php');
$status['login'] = file_exists('login.php');
$status['admin_dashboard'] = file_exists('admin/dashboard.php');
$status['student_dashboard'] = file_exists('student/dashboard.php');

echo "<table class='table table-striped'>";
echo "<tr><th>Componente</th><th>Status</th></th>";
echo "<tr><td>Arquivo .htaccess</td><td>" . ($status['htaccess'] ? '✅ OK' : '❌ Faltando') . "</td></tr>";
echo "<tr><td>mod_rewrite</td><td>" . ($status['mod_rewrite'] ? '✅ OK' : '❌ Não habilitado') . "</td></tr>";
echo "<tr><td>index.php</td><td>" . ($status['index'] ? '✅ OK' : '❌ Faltando') . "</td></tr>";
echo "<tr><td>login.php</td><td>" . ($status['login'] ? '✅ OK' : '❌ Faltando') . "</td></tr>";
echo "<tr><td>admin/dashboard.php</td><td>" . ($status['admin_dashboard'] ? '✅ OK' : '❌ Faltando') . "</td></tr>";
echo "<tr><td>student/dashboard.php</td><td>" . ($status['student_dashboard'] ? '✅ OK' : '❌ Faltando') . "</td></tr>";
echo "</table>";

$total_ok = array_sum($status);
$total_items = count($status);

echo "<p><strong>Status Geral:</strong> $total_ok/$total_items componentes OK</p>";

if ($total_ok === $total_items) {
    echo "<div class='alert alert-success'>🎉 Sistema funcionando perfeitamente!</div>";
} elseif ($total_ok >= $total_items - 1) {
    echo "<div class='alert alert-warning'>⚠️ Sistema funcionando com pequenos problemas</div>";
} else {
    echo "<div class='alert alert-danger'>❌ Sistema com problemas significativos</div>";
}
?>
