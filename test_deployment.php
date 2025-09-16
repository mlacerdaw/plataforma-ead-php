<?php
// Teste de deployment
echo '<h1>Teste de Deployment</h1>';
echo '<p>Servidor: ' . (strpos(__DIR__, '/home/') !== false ? 'Sim' : 'Não') . '</p>';
echo '<p>Diretório: ' . __DIR__ . '</p>';
echo '<p>PHP Version: ' . phpversion() . '</p>';

// Testar includes
echo '<h2>Testando Includes</h2>';

$files_to_test = [
    'includes/layout.php',
    'includes/url_helper.php',
    'config/database.php',
    'classes/User.php'
];

foreach ($files_to_test as $file) {
    $file_path = __DIR__ . '/' . $file;
    if (file_exists($file_path)) {
        echo '<p>✅ ' . $file . ' - OK</p>';
    } else {
        echo '<p>❌ ' . $file . ' - AUSENTE</p>';
    }
}
?>