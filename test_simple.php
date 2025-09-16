<?php
/**
 * TESTE SIMPLES - PLATAFORMA EAD
 * Teste básico para verificar se o servidor está funcionando
 */

echo "<h1>✅ Teste Simples - Plataforma EAD</h1>";
echo "<p>Se você está vendo esta página, o servidor PHP está funcionando!</p>";

echo "<h2>🔍 Informações do Servidor</h2>";
echo "<ul>";
echo "<li><strong>PHP Version:</strong> " . phpversion() . "</li>";
echo "<li><strong>Server:</strong> " . $_SERVER['SERVER_SOFTWARE'] . "</li>";
echo "<li><strong>Document Root:</strong> " . $_SERVER['DOCUMENT_ROOT'] . "</li>";
echo "<li><strong>Script Name:</strong> " . $_SERVER['SCRIPT_NAME'] . "</li>";
echo "<li><strong>Request URI:</strong> " . $_SERVER['REQUEST_URI'] . "</li>";
echo "</ul>";

echo "<h2>📁 Arquivos Disponíveis</h2>";
echo "<ul>";
$files = glob('*.php');
foreach ($files as $file) {
    echo "<li><a href='$file'>$file</a></li>";
}
echo "</ul>";

echo "<h2>🔧 Teste de .htaccess</h2>";
if (file_exists('.htaccess')) {
    echo "<p>✅ Arquivo .htaccess encontrado</p>";
    echo "<p><strong>Conteúdo:</strong></p>";
    echo "<pre>" . htmlspecialchars(file_get_contents('.htaccess')) . "</pre>";
} else {
    echo "<p>❌ Arquivo .htaccess não encontrado</p>";
}

echo "<h2>🌐 Teste de URLs</h2>";
echo "<p>Teste estas URLs:</p>";
echo "<ul>";
echo "<li><a href='/'>/ (Página inicial)</a></li>";
echo "<li><a href='/login'>/login</a></li>";
echo "<li><a href='/admin'>/admin</a></li>";
echo "<li><a href='/aluno'>/aluno</a></li>";
echo "</ul>";

echo "<h2>📋 Próximos Passos</h2>";
echo "<ol>";
echo "<li>Verifique se o servidor suporta mod_rewrite</li>";
echo "<li>Teste as URLs amigáveis</li>";
echo "<li>Verifique os logs de erro do servidor</li>";
echo "</ol>";
?>
