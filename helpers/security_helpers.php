<?php
/**
 * Helpers de Segurança - Plataforma EAD
 * Funções auxiliares para exibição segura de dados
 */

require_once __DIR__ . '/../classes/Security.php';

/**
 * Exibe dados de forma segura, escapando caracteres HTML
 */
function safe_output($data, $type = 'html') {
    if (is_null($data)) {
        return '';
    }
    
    switch ($type) {
        case 'html':
            return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
        case 'url':
            return urlencode($data);
        case 'js':
            return json_encode($data, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
        case 'attr':
            return htmlspecialchars($data, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        default:
            return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    }
}

/**
 * Gera um campo CSRF token para formulários
 */
function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . Security::generateCSRFToken() . '">';
}

/**
 * Verifica se o token CSRF é válido
 */
function verify_csrf() {
    if (!Security::verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        Security::logSecurityEvent('CSRF_TOKEN_INVALID', ['ip' => $_SERVER['REMOTE_ADDR']]);
        die('Token de segurança inválido.');
    }
}

/**
 * Sanitiza dados de entrada de forma segura
 */
function safe_input($data, $type = 'string') {
    return Security::sanitizeInput($data, $type);
}

/**
 * Valida dados de entrada
 */
function validate_input($data, $type = 'string', $required = true) {
    return Security::validateInput($data, $type, $required);
}

/**
 * Gera um ID único para elementos HTML
 */
function generate_element_id($prefix = 'element') {
    return $prefix . '_' . uniqid();
}

/**
 * Verifica se a requisição é AJAX
 */
function is_ajax_request() {
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

/**
 * Retorna resposta JSON segura
 */
function json_response($data, $status_code = 200) {
    http_response_code($status_code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
    exit;
}

/**
 * Redireciona de forma segura
 */
function safe_redirect($url, $status_code = 302) {
    // Verifica se a URL é relativa ou do mesmo domínio
    if (strpos($url, 'http') === 0) {
        $parsed_url = parse_url($url);
        $current_host = $_SERVER['HTTP_HOST'] ?? '';
        
        if ($parsed_url['host'] !== $current_host) {
            Security::logSecurityEvent('UNSAFE_REDIRECT_ATTEMPT', [
                'url' => $url,
                'ip' => $_SERVER['REMOTE_ADDR']
            ]);
            $url = '/';
        }
    }
    
    header("Location: $url", true, $status_code);
    exit;
}

/**
 * Gera um nonce para scripts inline
 */
function generate_nonce() {
    return base64_encode(random_bytes(16));
}

/**
 * Verifica nonce para scripts inline
 */
function verify_nonce($nonce) {
    // Implementação básica - em produção, use um sistema mais robusto
    return !empty($nonce) && strlen($nonce) === 24;
}

/**
 * Limpa dados de array recursivamente
 */
function clean_array($array) {
    if (!is_array($array)) {
        return Security::sanitizeInput($array, 'string');
    }
    
    $cleaned = [];
    foreach ($array as $key => $value) {
        $clean_key = Security::sanitizeInput($key, 'string');
        $cleaned[$clean_key] = is_array($value) ? clean_array($value) : Security::sanitizeInput($value, 'string');
    }
    
    return $cleaned;
}

/**
 * Gera um token seguro para URLs
 */
function generate_secure_token($length = 32) {
    return bin2hex(random_bytes($length));
}

/**
 * Verifica se o token da URL é válido
 */
function verify_secure_token($token, $stored_token) {
    return hash_equals($stored_token, $token);
}
?>
