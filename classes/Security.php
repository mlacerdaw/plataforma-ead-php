<?php
/**
 * Classe de Segurança - Plataforma EAD
 * Implementa proteções contra CSRF, XSS, Rate Limiting e outras vulnerabilidades
 */
class Security {
    private static $csrf_token_name = 'csrf_token';
    private static $rate_limit_file = __DIR__ . '/../data/rate_limits.json';
    
    /**
     * Gera um token CSRF único
     */
    public static function generateCSRFToken() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION[self::$csrf_token_name])) {
            $_SESSION[self::$csrf_token_name] = bin2hex(random_bytes(32));
        }
        
        return $_SESSION[self::$csrf_token_name];
    }
    
    /**
     * Verifica se o token CSRF é válido
     */
    public static function verifyCSRFToken($token) {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION[self::$csrf_token_name])) {
            return false;
        }
        
        return hash_equals($_SESSION[self::$csrf_token_name], $token);
    }
    
    /**
     * Sanitiza dados de entrada para prevenir XSS
     */
    public static function sanitizeInput($input, $type = 'string') {
        if (is_array($input)) {
            return array_map(function($item) use ($type) {
                return self::sanitizeInput($item, $type);
            }, $input);
        }
        
        switch ($type) {
            case 'email':
                return filter_var(trim($input), FILTER_SANITIZE_EMAIL);
            case 'int':
                return filter_var($input, FILTER_SANITIZE_NUMBER_INT);
            case 'float':
                return filter_var($input, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
            case 'url':
                return filter_var(trim($input), FILTER_SANITIZE_URL);
            case 'html':
                return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
            case 'string':
            default:
                return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
        }
    }
    
    /**
     * Valida dados de entrada
     */
    public static function validateInput($input, $type = 'string', $required = true) {
        if ($required && empty($input)) {
            return false;
        }
        
        if (!$required && empty($input)) {
            return true;
        }
        
        switch ($type) {
            case 'email':
                return filter_var($input, FILTER_VALIDATE_EMAIL) !== false;
            case 'int':
                return filter_var($input, FILTER_VALIDATE_INT) !== false;
            case 'float':
                return filter_var($input, FILTER_VALIDATE_FLOAT) !== false;
            case 'url':
                return filter_var($input, FILTER_VALIDATE_URL) !== false;
            case 'password':
                return strlen($input) >= 6;
            case 'string':
            default:
                return is_string($input) && strlen($input) > 0;
        }
    }
    
    /**
     * Rate Limiting - Verifica se o usuário excedeu o limite de tentativas
     */
    public static function checkRateLimit($identifier, $max_attempts = 5, $time_window = 300) {
        $rate_limits = self::loadRateLimits();
        $current_time = time();
        $key = md5($identifier);
        
        // Limpa tentativas antigas
        if (isset($rate_limits[$key])) {
            $rate_limits[$key] = array_filter($rate_limits[$key], function($timestamp) use ($current_time, $time_window) {
                return ($current_time - $timestamp) < $time_window;
            });
        }
        
        // Verifica se excedeu o limite
        if (isset($rate_limits[$key]) && count($rate_limits[$key]) >= $max_attempts) {
            return false;
        }
        
        // Adiciona nova tentativa
        if (!isset($rate_limits[$key])) {
            $rate_limits[$key] = [];
        }
        $rate_limits[$key][] = $current_time;
        
        self::saveRateLimits($rate_limits);
        return true;
    }
    
    /**
     * Carrega dados de rate limiting
     */
    private static function loadRateLimits() {
        if (!file_exists(self::$rate_limit_file)) {
            return [];
        }
        
        $data = file_get_contents(self::$rate_limit_file);
        return json_decode($data, true) ?: [];
    }
    
    /**
     * Salva dados de rate limiting
     */
    private static function saveRateLimits($rate_limits) {
        $dir = dirname(self::$rate_limit_file);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        
        file_put_contents(self::$rate_limit_file, json_encode($rate_limits));
    }
    
    /**
     * Gera hash seguro para senhas
     */
    public static function hashPassword($password) {
        return password_hash($password, PASSWORD_DEFAULT);
    }
    
    /**
     * Verifica senha
     */
    public static function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }
    
    /**
     * Gera token seguro para reset de senha
     */
    public static function generateSecureToken($length = 32) {
        return bin2hex(random_bytes($length));
    }
    
    /**
     * Headers de segurança
     */
    public static function setSecurityHeaders() {
        // Previne clickjacking
        header('X-Frame-Options: DENY');
        
        // Previne MIME type sniffing
        header('X-Content-Type-Options: nosniff');
        
        // XSS Protection
        header('X-XSS-Protection: 1; mode=block');
        
        // Referrer Policy
        header('Referrer-Policy: strict-origin-when-cross-origin');
        
        // Content Security Policy básico
        header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com; img-src 'self' data: https:; font-src 'self' https://cdnjs.cloudflare.com;");
    }
    
    /**
     * Log de segurança
     */
    public static function logSecurityEvent($event, $details = []) {
        $log_file = __DIR__ . '/../logs/security.log';
        $log_dir = dirname($log_file);
        
        if (!is_dir($log_dir)) {
            mkdir($log_dir, 0755, true);
        }
        
        $log_entry = [
            'timestamp' => date('Y-m-d H:i:s'),
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
            'event' => $event,
            'details' => $details
        ];
        
        file_put_contents($log_file, json_encode($log_entry) . "\n", FILE_APPEND | LOCK_EX);
    }
    
    /**
     * Verifica se a requisição é segura (HTTPS em produção)
     */
    public static function isSecureRequest() {
        return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || 
               $_SERVER['SERVER_PORT'] == 443 ||
               (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
    }
    
    /**
     * Validação de upload de arquivo
     */
    public static function validateFileUpload($file, $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx'], $max_size = 5242880) {
        if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            return ['success' => false, 'message' => 'Arquivo inválido'];
        }
        
        // Verifica tamanho
        if ($file['size'] > $max_size) {
            return ['success' => false, 'message' => 'Arquivo muito grande'];
        }
        
        // Verifica tipo
        $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($file_extension, $allowed_types)) {
            return ['success' => false, 'message' => 'Tipo de arquivo não permitido'];
        }
        
        // Verifica MIME type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime_type = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        $allowed_mimes = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'pdf' => 'application/pdf',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
        ];
        
        if (!isset($allowed_mimes[$file_extension]) || $mime_type !== $allowed_mimes[$file_extension]) {
            return ['success' => false, 'message' => 'Tipo MIME inválido'];
        }
        
        return ['success' => true, 'message' => 'Arquivo válido'];
    }
}
?>
