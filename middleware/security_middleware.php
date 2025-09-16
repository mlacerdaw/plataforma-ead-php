<?php
/**
 * Middleware de Segurança - Plataforma EAD
 * Aplica proteções de segurança em todas as requisições
 */

require_once __DIR__ . '/../config/security_config.php';
require_once __DIR__ . '/../classes/Security.php';

class SecurityMiddleware {
    
    /**
     * Aplica todas as proteções de segurança
     */
    public static function apply() {
        self::setSecurityHeaders();
        self::checkHTTPS();
        self::checkRequestMethod();
        self::validateInput();
        self::checkRateLimit();
        self::logRequest();
    }
    
    /**
     * Define headers de segurança
     */
    private static function setSecurityHeaders() {
        foreach (SECURITY_HEADERS as $header => $value) {
            header("$header: $value");
        }
    }
    
    /**
     * Verifica se a requisição é HTTPS em produção
     */
    private static function checkHTTPS() {
        if (FORCE_HTTPS && !Security::isSecureRequest()) {
            $redirect_url = 'https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            header("Location: $redirect_url", true, 301);
            exit;
        }
    }
    
    /**
     * Verifica se o método da requisição é permitido
     */
    private static function checkRequestMethod() {
        $allowed_methods = ['GET', 'POST', 'PUT', 'DELETE', 'PATCH'];
        if (!in_array($_SERVER['REQUEST_METHOD'], $allowed_methods)) {
            Security::logSecurityEvent('INVALID_REQUEST_METHOD', [
                'method' => $_SERVER['REQUEST_METHOD'],
                'ip' => $_SERVER['REMOTE_ADDR']
            ]);
            http_response_code(405);
            die('Método não permitido');
        }
    }
    
    /**
     * Valida dados de entrada básicos
     */
    private static function validateInput() {
        // Verifica se há tentativas de SQL injection básicas
        $input_string = json_encode($_REQUEST);
        $sql_patterns = [
            '/(\b(SELECT|INSERT|UPDATE|DELETE|DROP|CREATE|ALTER|EXEC|UNION|SCRIPT)\b)/i',
            '/(\b(OR|AND)\s+\d+\s*=\s*\d+)/i',
            '/(\b(OR|AND)\s+\'\s*=\s*\')/i',
            '/(\b(OR|AND)\s+\"\s*=\s*\")/i',
            '/(\b(OR|AND)\s+1\s*=\s*1)/i',
            '/(\b(OR|AND)\s+\'\s*=\s*\'\s*--)/i',
            '/(\b(OR|AND)\s+\"\s*=\s*\"\s*--)/i'
        ];
        
        foreach ($sql_patterns as $pattern) {
            if (preg_match($pattern, $input_string)) {
                Security::logSecurityEvent('SQL_INJECTION_ATTEMPT', [
                    'pattern' => $pattern,
                    'input' => substr($input_string, 0, 500),
                    'ip' => $_SERVER['REMOTE_ADDR']
                ]);
                http_response_code(400);
                die('Dados inválidos detectados');
            }
        }
        
        // Verifica se há tentativas de XSS básicas
        $xss_patterns = [
            '/<script[^>]*>.*?<\/script>/i',
            '/<iframe[^>]*>.*?<\/iframe>/i',
            '/<object[^>]*>.*?<\/object>/i',
            '/<embed[^>]*>.*?<\/embed>/i',
            '/javascript:/i',
            '/vbscript:/i',
            '/onload\s*=/i',
            '/onerror\s*=/i',
            '/onclick\s*=/i'
        ];
        
        foreach ($xss_patterns as $pattern) {
            if (preg_match($pattern, $input_string)) {
                Security::logSecurityEvent('XSS_ATTEMPT', [
                    'pattern' => $pattern,
                    'input' => substr($input_string, 0, 500),
                    'ip' => $_SERVER['REMOTE_ADDR']
                ]);
                http_response_code(400);
                die('Conteúdo malicioso detectado');
            }
        }
    }
    
    /**
     * Aplica rate limiting baseado no tipo de requisição
     */
    private static function checkRateLimit() {
        $client_ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $request_uri = $_SERVER['REQUEST_URI'] ?? '';
        
        // Rate limiting para login
        if (strpos($request_uri, 'login.php') !== false && $_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Security::checkRateLimit($client_ip, RATE_LIMIT_LOGIN_ATTEMPTS, RATE_LIMIT_LOGIN_WINDOW)) {
                Security::logSecurityEvent('RATE_LIMIT_EXCEEDED', [
                    'type' => 'login',
                    'ip' => $client_ip,
                    'uri' => $request_uri
                ]);
                http_response_code(429);
                die('Muitas tentativas. Tente novamente em alguns minutos.');
            }
        }
        
        // Rate limiting para APIs
        if (strpos($request_uri, '/api/') !== false) {
            if (!Security::checkRateLimit($client_ip . '_api', RATE_LIMIT_API_ATTEMPTS, RATE_LIMIT_API_WINDOW)) {
                Security::logSecurityEvent('RATE_LIMIT_EXCEEDED', [
                    'type' => 'api',
                    'ip' => $client_ip,
                    'uri' => $request_uri
                ]);
                http_response_code(429);
                die('Rate limit excedido para API');
            }
        }
    }
    
    /**
     * Registra a requisição para auditoria
     */
    private static function logRequest() {
        if (AUDIT_ENABLED) {
            $log_data = [
                'timestamp' => date('Y-m-d H:i:s'),
                'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
                'method' => $_SERVER['REQUEST_METHOD'] ?? 'unknown',
                'uri' => $_SERVER['REQUEST_URI'] ?? 'unknown',
                'referer' => $_SERVER['HTTP_REFERER'] ?? 'unknown',
                'user_id' => $_SESSION['user_id'] ?? null
            ];
            
            $log_file = AUDIT_LOG_PATH;
            $log_dir = dirname($log_file);
            
            if (!is_dir($log_dir)) {
                mkdir($log_dir, 0755, true);
            }
            
            file_put_contents($log_file, json_encode($log_data) . "\n", FILE_APPEND | LOCK_EX);
        }
    }
    
    /**
     * Verifica se o usuário tem permissão para acessar a página
     */
    public static function checkPermission($required_type = null) {
        if (!isLoggedIn()) {
            header('Location: login.php');
            exit;
        }
        
        if ($required_type && $_SESSION['user_type'] !== $required_type) {
            Security::logSecurityEvent('UNAUTHORIZED_ACCESS', [
                'user_id' => $_SESSION['user_id'],
                'user_type' => $_SESSION['user_type'],
                'required_type' => $required_type,
                'uri' => $_SERVER['REQUEST_URI']
            ]);
            http_response_code(403);
            die('Acesso negado');
        }
    }
    
    /**
     * Verifica se o IP está na whitelist (para admin)
     */
    public static function checkIPWhitelist() {
        if (!empty(ADMIN_IP_WHITELIST)) {
            $client_ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
            if (!in_array($client_ip, ADMIN_IP_WHITELIST)) {
                Security::logSecurityEvent('IP_NOT_WHITELISTED', [
                    'ip' => $client_ip,
                    'whitelist' => ADMIN_IP_WHITELIST
                ]);
                http_response_code(403);
                die('Acesso negado - IP não autorizado');
            }
        }
    }
    
    /**
     * Limpa dados de entrada de forma recursiva
     */
    public static function cleanInput($data) {
        if (is_array($data)) {
            return array_map([self::class, 'cleanInput'], $data);
        }
        
        if (is_string($data)) {
            return Security::sanitizeInput($data, 'string');
        }
        
        return $data;
    }
    
    /**
     * Valida upload de arquivo
     */
    public static function validateFileUpload($file) {
        return Security::validateFileUpload($file, ALLOWED_FILE_TYPES, MAX_FILE_SIZE);
    }
    
    /**
     * Gera token CSRF para formulários
     */
    public static function generateCSRFToken() {
        return Security::generateCSRFToken();
    }
    
    /**
     * Verifica token CSRF
     */
    public static function verifyCSRFToken($token) {
        return Security::verifyCSRFToken($token);
    }
    
    /**
     * Limpa logs antigos automaticamente
     */
    public static function cleanupOldLogs() {
        if (AUTO_CLEANUP_ENABLED) {
            $log_files = [
                LOG_FILE_PATH,
                AUDIT_LOG_PATH
            ];
            
            foreach ($log_files as $log_file) {
                if (file_exists($log_file) && filesize($log_file) > LOG_MAX_SIZE) {
                    // Rotaciona o log
                    $backup_file = $log_file . '.' . date('Y-m-d-H-i-s');
                    rename($log_file, $backup_file);
                    
                    // Remove logs antigos
                    $log_dir = dirname($log_file);
                    $files = glob($log_dir . '/*.log.*');
                    foreach ($files as $file) {
                        if (filemtime($file) < strtotime('-' . LOG_RETENTION_DAYS . ' days')) {
                            unlink($file);
                        }
                    }
                }
            }
        }
    }
}

// Aplica o middleware automaticamente se não estiver em modo de teste
if (!defined('SKIP_SECURITY_MIDDLEWARE')) {
    SecurityMiddleware::apply();
}
?>
