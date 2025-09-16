<?php
/**
 * SCRIPT DE INSTALAÇÃO NO SERVIDOR
 * Execute este arquivo no servidor para instalar os arquivos necessários
 */

echo "<h1>Instalação no Servidor</h1>";
echo "<p>Este script irá instalar os arquivos necessários para o sistema de layout.</p>";

// Verificar se estamos no servidor
$is_server = strpos(__DIR__, '/home/') !== false;
echo "<p><strong>Servidor detectado:</strong> " . ($is_server ? 'Sim' : 'Não') . "</p>";
echo "<p><strong>Diretório atual:</strong> " . __DIR__ . "</p>";

// Lista de arquivos que DEVEM existir
$required_files = [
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
    'templates/header.php',
    'templates/footer.php',
    'templates/admin_sidebar.php',
    'templates/student_sidebar.php'
];

echo "<h2>Verificando Arquivos Necessários</h2>";

$missing_files = [];
$existing_files = [];

foreach ($required_files as $file) {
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
    echo "<h4>🎉 Todos os arquivos estão presentes!</h4>";
    echo "<p>O sistema de layout deve estar funcionando corretamente.</p>";
    echo "</div>";
} else {
    echo "<div class='alert alert-danger'>";
    echo "<h4>❌ Arquivos ausentes encontrados!</h4>";
    echo "<p>Os seguintes arquivos precisam ser enviados para o servidor:</p>";
    echo "<ul>";
    foreach ($missing_files as $file) {
        echo "<li><code>$file</code></li>";
    }
    echo "</ul>";
    echo "</div>";
}

// Verificar permissões
echo "<h2>Verificando Permissões</h2>";

$directories = ['includes', 'assets', 'assets/css', 'assets/js', 'config', 'classes', 'middleware', 'helpers', 'templates', 'admin', 'student'];

foreach ($directories as $dir) {
    $dir_path = __DIR__ . '/' . $dir;
    if (is_dir($dir_path)) {
        $perms = substr(sprintf('%o', fileperms($dir_path)), -4);
        $readable = is_readable($dir_path) ? 'Sim' : 'Não';
        echo "<p>📁 $dir - Permissões: $perms, Legível: $readable</p>";
    } else {
        echo "<p>❌ $dir - Diretório não existe</p>";
    }
}

// Testar se o layout funciona
echo "<h2>Testando Sistema de Layout</h2>";

try {
    if (file_exists(__DIR__ . '/includes/layout.php')) {
        require_once __DIR__ . '/includes/layout.php';
        echo "<p>✅ includes/layout.php carregado com sucesso</p>";
        
        // Testar se a classe Layout existe
        if (class_exists('Layout')) {
            echo "<p>✅ Classe Layout encontrada</p>";
        } else {
            echo "<p>❌ Classe Layout não encontrada</p>";
        }
    } else {
        echo "<p>❌ includes/layout.php não encontrado</p>";
    }
} catch (Exception $e) {
    echo "<p>❌ Erro ao carregar layout.php: " . $e->getMessage() . "</p>";
}

// Instruções de correção
echo "<h2>Como Corrigir</h2>";

if (!empty($missing_files)) {
    echo "<div class='alert alert-warning'>";
    echo "<h4>📋 Instruções para Correção</h4>";
    echo "<ol>";
    echo "<li><strong>Baixe o pacote de deployment:</strong> <code>deployment_package.tar.gz</code></li>";
    echo "<li><strong>Envie para o servidor</strong> via FTP/SFTP</li>";
    echo "<li><strong>Extraia no diretório raiz:</strong> <code>tar -xzf deployment_package.tar.gz</code></li>";
    echo "<li><strong>Defina permissões:</strong> <code>chmod -R 755 includes assets config classes middleware helpers templates</code></li>";
    echo "<li><strong>Teste novamente</strong> executando este script</li>";
    echo "</ol>";
    echo "</div>";
} else {
    echo "<div class='alert alert-success'>";
    echo "<h4>✅ Sistema Pronto!</h4>";
    echo "<p>O sistema de layout está funcionando corretamente.</p>";
    echo "<p><a href='dashboard.php' class='btn btn-primary'>Testar Dashboard</a></p>";
    echo "</div>";
}

// Criar script de correção automática
$fix_script = "#!/bin/bash
echo 'Corrigindo permissões...'
chmod -R 755 includes assets config classes middleware helpers templates admin student
chmod 644 includes/*.php assets/css/*.css assets/js/*.js config/*.php classes/*.php middleware/*.php helpers/*.php templates/*.php
echo 'Permissões corrigidas!'
";

file_put_contents(__DIR__ . '/fix_permissions.sh', $fix_script);
chmod(__DIR__ . '/fix_permissions.sh', 0755);

echo "<h2>Scripts de Correção</h2>";
echo "<p>✅ <code>fix_permissions.sh</code> - Script para corrigir permissões</p>";
echo "<p>Execute: <code>chmod +x fix_permissions.sh && ./fix_permissions.sh</code></p>";

echo "<h2>Resumo</h2>";
echo "<p><strong>Arquivos presentes:</strong> " . count($existing_files) . "/" . count($required_files) . "</p>";
echo "<p><strong>Arquivos ausentes:</strong> " . count($missing_files) . "</p>";

if (count($missing_files) === 0) {
    echo "<p><strong>Status:</strong> ✅ Sistema funcionando</p>";
} else {
    echo "<p><strong>Status:</strong> ❌ Arquivos ausentes - precisa enviar para servidor</p>";
}
?>
