<?php
/**
 * Teste de Segurança - Plataforma EAD
 * Verifica se todas as proteções de segurança estão funcionando
 */

// Definir para não aplicar middleware automaticamente
define('SKIP_SECURITY_MIDDLEWARE', true);

require_once 'config/database.php';
require_once 'config/session.php';
require_once 'classes/Security.php';
require_once 'helpers/security_helpers.php';

// Headers de segurança
Security::setSecurityHeaders();

echo "<!DOCTYPE html>
<html lang='pt-BR'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Teste de Segurança - Plataforma EAD</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css' rel='stylesheet'>
    <style>
        body { background: #f8f9fa; padding: 2rem 0; }
        .test-card { margin-bottom: 1rem; }
        .test-pass { border-left: 4px solid #28a745; }
        .test-fail { border-left: 4px solid #dc3545; }
        .test-warning { border-left: 4px solid #ffc107; }
    </style>
</head>
<body>
<div class='container'>
    <div class='row justify-content-center'>
        <div class='col-md-10'>
            <h1 class='text-center mb-4'>
                <i class='fas fa-shield-alt'></i> Teste de Segurança
            </h1>
";

$tests_passed = 0;
$tests_total = 0;

// Função para executar teste
function runTest($name, $test_function) {
    global $tests_passed, $tests_total;
    $tests_total++;
    
    echo "<div class='card test-card'>";
    echo "<div class='card-body'>";
    echo "<h5 class='card-title'>$name</h5>";
    
    try {
        $result = $test_function();
        if ($result) {
            echo "<p class='text-success'><i class='fas fa-check'></i> PASSOU</p>";
            $tests_passed++;
        } else {
            echo "<p class='text-danger'><i class='fas fa-times'></i> FALHOU</p>";
        }
    } catch (Exception $e) {
        echo "<p class='text-danger'><i class='fas fa-times'></i> ERRO: " . $e->getMessage() . "</p>";
    }
    
    echo "</div></div>";
}

// Teste 1: Geração de Token CSRF
runTest("Geração de Token CSRF", function() {
    $token1 = Security::generateCSRFToken();
    $token2 = Security::generateCSRFToken();
    
    // Tokens devem ser iguais na mesma sessão
    return $token1 === $token2 && strlen($token1) === 64;
});

// Teste 2: Verificação de Token CSRF
runTest("Verificação de Token CSRF", function() {
    $token = Security::generateCSRFToken();
    $valid = Security::verifyCSRFToken($token);
    $invalid = Security::verifyCSRFToken('invalid_token');
    
    return $valid && !$invalid;
});

// Teste 3: Sanitização de Input
runTest("Sanitização de Input", function() {
    $malicious_input = "<script>alert('xss')</script>";
    $sanitized = Security::sanitizeInput($malicious_input, 'string');
    
    return strpos($sanitized, '<script>') === false;
});

// Teste 4: Validação de Email
runTest("Validação de Email", function() {
    $valid_email = Security::validateInput('test@example.com', 'email', true);
    $invalid_email = Security::validateInput('invalid-email', 'email', true);
    
    return $valid_email && !$invalid_email;
});

// Teste 5: Rate Limiting
runTest("Rate Limiting", function() {
    $test_ip = '192.168.1.100';
    
    // Limpar rate limits anteriores
    $rate_limits = [];
    file_put_contents(__DIR__ . '/data/rate_limits.json', json_encode($rate_limits));
    
    // Primeira tentativa deve passar
    $first_attempt = Security::checkRateLimit($test_ip, 2, 60);
    
    // Segunda tentativa deve passar
    $second_attempt = Security::checkRateLimit($test_ip, 2, 60);
    
    // Terceira tentativa deve falhar
    $third_attempt = Security::checkRateLimit($test_ip, 2, 60);
    
    return $first_attempt && $second_attempt && !$third_attempt;
});

// Teste 6: Hash de Senha
runTest("Hash de Senha", function() {
    $password = 'test_password_123';
    $hash = Security::hashPassword($password);
    $verify = Security::verifyPassword($password, $hash);
    $verify_wrong = Security::verifyPassword('wrong_password', $hash);
    
    return $verify && !$verify_wrong && $password !== $hash;
});

// Teste 7: Headers de Segurança
runTest("Headers de Segurança", function() {
    $headers = headers_list();
    $security_headers = [
        'X-Frame-Options',
        'X-Content-Type-Options',
        'X-XSS-Protection'
    ];
    
    $found_headers = 0;
    foreach ($headers as $header) {
        foreach ($security_headers as $security_header) {
            if (strpos($header, $security_header) !== false) {
                $found_headers++;
                break;
            }
        }
    }
    
    return $found_headers >= 2; // Pelo menos 2 headers de segurança
});

// Teste 8: Validação de Upload
runTest("Validação de Upload", function() {
    // Simular arquivo válido
    $valid_file = [
        'tmp_name' => tempnam(sys_get_temp_dir(), 'test'),
        'name' => 'test.jpg',
        'size' => 1024,
        'type' => 'image/jpeg',
        'error' => UPLOAD_ERR_OK
    ];
    
    // Simular arquivo inválido
    $invalid_file = [
        'tmp_name' => tempnam(sys_get_temp_dir(), 'test'),
        'name' => 'test.exe',
        'size' => 1024,
        'type' => 'application/x-executable',
        'error' => UPLOAD_ERR_OK
    ];
    
    $valid_result = Security::validateFileUpload($valid_file);
    $invalid_result = Security::validateFileUpload($invalid_file);
    
    // Limpar arquivos temporários
    unlink($valid_file['tmp_name']);
    unlink($invalid_file['tmp_name']);
    
    return $valid_result['success'] && !$invalid_result['success'];
});

// Teste 9: Conexão com Banco Segura
runTest("Conexão com Banco Segura", function() {
    try {
        $database = new Database();
        $db = $database->getConnection();
        
        if (!$db) return false;
        
        // Testar prepared statement
        $stmt = $db->prepare("SELECT COUNT(*) as total FROM usuarios WHERE 1 = :test");
        $stmt->bindParam(':test', 1);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return isset($result['total']);
    } catch (Exception $e) {
        return false;
    }
});

// Teste 10: Log de Segurança
runTest("Log de Segurança", function() {
    $log_file = __DIR__ . '/logs/security.log';
    $log_dir = dirname($log_file);
    
    if (!is_dir($log_dir)) {
        mkdir($log_dir, 0755, true);
    }
    
    Security::logSecurityEvent('TEST_EVENT', ['test' => true]);
    
    return file_exists($log_file) && filesize($log_file) > 0;
});

// Resultado final
$percentage = round(($tests_passed / $tests_total) * 100, 2);

echo "
            <div class='card mt-4'>
                <div class='card-body text-center'>
                    <h3>Resultado Final</h3>
                    <div class='progress mb-3' style='height: 30px;'>
                        <div class='progress-bar " . ($percentage >= 80 ? 'bg-success' : ($percentage >= 60 ? 'bg-warning' : 'bg-danger')) . "' 
                             role='progressbar' 
                             style='width: $percentage%' 
                             aria-valuenow='$percentage' 
                             aria-valuemin='0' 
                             aria-valuemax='100'>
                            $percentage%
                        </div>
                    </div>
                    <p class='mb-0'>
                        <strong>$tests_passed de $tests_total</strong> testes passaram
                    </p>
                </div>
            </div>
            
            <div class='text-center mt-4'>
                <a href='login.php' class='btn btn-primary'>
                    <i class='fas fa-arrow-left'></i> Voltar ao Login
                </a>
                <a href='dashboard.php' class='btn btn-success'>
                    <i class='fas fa-tachometer-alt'></i> Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

<script src='https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js'></script>
<script src='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js'></script>
</body>
</html>";

// Limpar dados de teste
if (file_exists(__DIR__ . '/data/rate_limits.json')) {
    unlink(__DIR__ . '/data/rate_limits.json');
}
?>
