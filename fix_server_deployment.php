<?php
/**
 * SCRIPT PARA CORRIGIR DEPLOYMENT NO SERVIDOR
 * Verifica e corrige arquivos ausentes
 */

echo "<h1>Correção de Deployment no Servidor</h1>";
echo "<p>Verificando e corrigindo arquivos ausentes no servidor.</p>";

// Verificar se estamos no servidor ou local
$is_server = strpos(__DIR__, '/home/') !== false;
$server_path = $is_server ? '/home/u795522601/domains/portal-ead.nortweb.com.br/public_html' : __DIR__;

echo "<p><strong>Diretório atual:</strong> " . __DIR__ . "</p>";
echo "<p><strong>Servidor detectado:</strong> " . ($is_server ? 'Sim' : 'Não') . "</p>";

// Lista de arquivos essenciais que devem existir
$essential_files = [
    'includes/layout.php',
    'includes/url_helper.php',
    'includes/router.php',
    'assets/css/modern-theme.css',
    'assets/js/theme-toggle.js',
    'config/database.php',
    'config/session.php',
    'config/security_config.php',
    'classes/User.php',
    'classes/Course.php',
    'classes/Classroom.php',
    'classes/Lesson.php',
    'classes/Quiz.php',
    'classes/Progress.php',
    'classes/Certificate.php',
    'classes/Notification.php',
    'classes/Report.php',
    'classes/Security.php',
    'classes/Enrollment.php',
    'middleware/security_middleware.php',
    'helpers/security_helpers.php',
];

echo "<h2>Verificando Arquivos Essenciais</h2>";

$missing_files = [];
$existing_files = [];

foreach ($essential_files as $file) {
    $file_path = __DIR__ . '/' . $file;
    if (file_exists($file_path)) {
        echo "<p>✅ $file - OK</p>";
        $existing_files[] = $file;
    } else {
        echo "<p>❌ $file - AUSENTE</p>";
        $missing_files[] = $file;
    }
}

if (empty($missing_files)) {
    echo "<div class='alert alert-success'>";
    echo "<h4>✅ Todos os arquivos essenciais estão presentes!</h4>";
    echo "<p>O problema pode ser de permissões ou caminho incorreto.</p>";
    echo "</div>";
} else {
    echo "<div class='alert alert-danger'>";
    echo "<h4>❌ Arquivos ausentes encontrados!</h4>";
    echo "<p>Os seguintes arquivos precisam ser enviados para o servidor:</p>";
    echo "<ul>";
    foreach ($missing_files as $file) {
        echo "<li>$file</li>";
    }
    echo "</ul>";
    echo "</div>";
}

// Verificar permissões
echo "<h2>Verificando Permissões</h2>";

$directories_to_check = [
    'includes',
    'assets/css',
    'assets/js',
    'config',
    'classes',
    'middleware',
    'helpers',
    'templates',
    'admin',
    'student'
];

foreach ($directories_to_check as $dir) {
    $dir_path = __DIR__ . '/' . $dir;
    if (is_dir($dir_path)) {
        $perms = substr(sprintf('%o', fileperms($dir_path)), -4);
        $readable = is_readable($dir_path) ? 'Sim' : 'Não';
        $writable = is_writable($dir_path) ? 'Sim' : 'Não';
        echo "<p>📁 $dir - Permissões: $perms, Legível: $readable, Gravável: $writable</p>";
    } else {
        echo "<p>❌ $dir - Diretório não existe</p>";
    }
}

// Criar script de correção
echo "<h2>Script de Correção</h2>";

$fix_script = "#!/bin/bash
# Script para corrigir deployment no servidor

echo 'Corrigindo deployment...'

# Criar diretórios se não existirem
mkdir -p includes assets/css assets/js config classes middleware helpers templates admin student

# Definir permissões corretas
chmod 755 includes assets/css assets/js config classes middleware helpers templates admin student
chmod 644 includes/*.php assets/css/*.css assets/js/*.js config/*.php classes/*.php middleware/*.php helpers/*.php templates/*.php

echo 'Deployment corrigido!'
";

file_put_contents(__DIR__ . '/fix_deployment.sh', $fix_script);
chmod(__DIR__ . '/fix_deployment.sh', 0755);

echo "<p>✅ Script de correção criado: <code>fix_deployment.sh</code></p>";

// Verificar se o problema é de caminho
echo "<h2>Verificação de Caminhos</h2>";

$dashboard_path = __DIR__ . '/dashboard.php';
if (file_exists($dashboard_path)) {
    $content = file_get_contents($dashboard_path);
    if (strpos($content, 'includes/layout.php') !== false) {
        echo "<p>✅ dashboard.php contém referência ao layout.php</p>";
        
        // Verificar se o caminho está correto
        if (strpos($content, "__DIR__ . '/../includes/layout.php'") !== false) {
            echo "<p>✅ Caminho relativo correto no dashboard.php</p>";
        } else {
            echo "<p>⚠️ Caminho pode estar incorreto no dashboard.php</p>";
        }
    } else {
        echo "<p>❌ dashboard.php não contém referência ao layout.php</p>";
    }
} else {
    echo "<p>❌ dashboard.php não encontrado</p>";
}

// Criar arquivo de teste
echo "<h2>Criando Arquivo de Teste</h2>";

$test_content = "<?php
// Teste de deployment
echo '<h1>Teste de Deployment</h1>';
echo '<p>Servidor: ' . (strpos(__DIR__, '/home/') !== false ? 'Sim' : 'Não') . '</p>';
echo '<p>Diretório: ' . __DIR__ . '</p>';
echo '<p>PHP Version: ' . phpversion() . '</p>';

// Testar includes
echo '<h2>Testando Includes</h2>';

\$files_to_test = [
    'includes/layout.php',
    'includes/url_helper.php',
    'config/database.php',
    'classes/User.php'
];

foreach (\$files_to_test as \$file) {
    \$file_path = __DIR__ . '/' . \$file;
    if (file_exists(\$file_path)) {
        echo '<p>✅ ' . \$file . ' - OK</p>';
    } else {
        echo '<p>❌ ' . \$file . ' - AUSENTE</p>';
    }
}
?>";

file_put_contents(__DIR__ . '/test_deployment.php', $test_content);

echo "<p>✅ Arquivo de teste criado: <code>test_deployment.php</code></p>";

echo "<h2>Próximos Passos</h2>";
echo "<ol>";
echo "<li>Execute: <code>php test_deployment.php</code> para verificar o servidor</li>";
echo "<li>Se arquivos estiverem ausentes, envie-os via FTP/SFTP</li>";
echo "<li>Execute: <code>chmod +x fix_deployment.sh && ./fix_deployment.sh</code></li>";
echo "<li>Teste novamente as páginas</li>";
echo "</ol>";

echo "<h2>Arquivos que DEVEM existir no servidor:</h2>";
echo "<ul>";
foreach ($essential_files as $file) {
    $status = file_exists(__DIR__ . '/' . $file) ? '✅' : '❌';
    echo "<li>$status $file</li>";
}
echo "</ul>";

echo "<p><strong>Se arquivos estiverem ausentes, você precisa enviá-los para o servidor!</strong></p>";
?>
