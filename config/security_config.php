<?php
/**
 * Configurações de Segurança - Plataforma EAD
 * Centraliza todas as configurações de segurança do sistema
 */

// Configurações de Rate Limiting
define('RATE_LIMIT_LOGIN_ATTEMPTS', 5);
define('RATE_LIMIT_LOGIN_WINDOW', 300); // 5 minutos
define('RATE_LIMIT_API_ATTEMPTS', 100);
define('RATE_LIMIT_API_WINDOW', 3600); // 1 hora

// Configurações de Sessão
define('SESSION_TIMEOUT', 1800); // 30 minutos
define('SESSION_REGENERATE_INTERVAL', 300); // 5 minutos

// Configurações de Upload
define('MAX_FILE_SIZE', 5242880); // 5MB
define('ALLOWED_FILE_TYPES', ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx']);
define('UPLOAD_PATH', __DIR__ . '/../uploads/');

// Configurações de Senha
define('MIN_PASSWORD_LENGTH', 6);
define('PASSWORD_REQUIRE_SPECIAL_CHARS', false);
define('PASSWORD_REQUIRE_NUMBERS', false);
define('PASSWORD_REQUIRE_UPPERCASE', false);

// Configurações de Log
define('LOG_SECURITY_EVENTS', true);
define('LOG_FILE_PATH', __DIR__ . '/../logs/security.log');
define('LOG_MAX_SIZE', 10485760); // 10MB
define('LOG_RETENTION_DAYS', 30);

// Configurações de CSRF
define('CSRF_TOKEN_LIFETIME', 3600); // 1 hora
define('CSRF_TOKEN_NAME', 'csrf_token');

// Configurações de Headers de Segurança
define('SECURITY_HEADERS', [
    'X-Frame-Options' => 'DENY',
    'X-Content-Type-Options' => 'nosniff',
    'X-XSS-Protection' => '1; mode=block',
    'Referrer-Policy' => 'strict-origin-when-cross-origin',
    'Content-Security-Policy' => "default-src 'self'; script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com; img-src 'self' data: https:; font-src 'self' https://cdnjs.cloudflare.com;"
]);

// Configurações de Validação
define('VALIDATION_RULES', [
    'email' => [
        'required' => true,
        'type' => 'email',
        'max_length' => 255
    ],
    'password' => [
        'required' => true,
        'type' => 'password',
        'min_length' => MIN_PASSWORD_LENGTH
    ],
    'nome' => [
        'required' => true,
        'type' => 'string',
        'max_length' => 255
    ],
    'tipo' => [
        'required' => true,
        'type' => 'string',
        'allowed_values' => ['admin', 'aluno', 'professor']
    ]
]);

// Configurações de Sanitização
define('SANITIZATION_RULES', [
    'string' => 'htmlspecialchars',
    'email' => 'filter_var',
    'int' => 'filter_var',
    'float' => 'filter_var',
    'url' => 'filter_var'
]);

// Configurações de Log de Segurança
define('SECURITY_LOG_EVENTS', [
    'LOGIN_SUCCESS',
    'LOGIN_FAILED',
    'CSRF_TOKEN_INVALID',
    'RATE_LIMIT_EXCEEDED',
    'UNAUTHORIZED_ACCESS',
    'FILE_UPLOAD_ATTEMPT',
    'SQL_INJECTION_ATTEMPT',
    'XSS_ATTEMPT',
    'UNSAFE_REDIRECT_ATTEMPT'
]);

// Configurações de Ambiente
define('ENVIRONMENT', 'development'); // development, staging, production
define('DEBUG_MODE', ENVIRONMENT === 'development');

// Configurações de HTTPS
define('FORCE_HTTPS', ENVIRONMENT === 'production');
define('SECURE_COOKIES', ENVIRONMENT === 'production');

// Configurações de Backup de Segurança
define('BACKUP_ENABLED', true);
define('BACKUP_FREQUENCY', 'daily'); // daily, weekly, monthly
define('BACKUP_RETENTION_DAYS', 30);

// Configurações de Monitoramento
define('MONITORING_ENABLED', true);
define('ALERT_ON_FAILED_LOGINS', 10); // Alertar após 10 tentativas falhadas
define('ALERT_ON_RATE_LIMIT', 5); // Alertar após 5 excedências de rate limit

// Configurações de Criptografia
define('ENCRYPTION_METHOD', 'AES-256-CBC');
define('ENCRYPTION_KEY_LENGTH', 32);

// Configurações de Timeout
define('REQUEST_TIMEOUT', 30); // 30 segundos
define('DATABASE_TIMEOUT', 10); // 10 segundos

// Configurações de Cache de Segurança
define('CACHE_SECURITY_DATA', true);
define('CACHE_TTL', 300); // 5 minutos

// Configurações de IP Whitelist (para admin)
define('ADMIN_IP_WHITELIST', []); // Array de IPs permitidos para admin

// Configurações de Geolocalização
define('GEO_BLOCKING_ENABLED', false);
define('BLOCKED_COUNTRIES', []); // Array de códigos de países bloqueados

// Configurações de 2FA (Two-Factor Authentication)
define('TWO_FA_ENABLED', false);
define('TWO_FA_ISSUER', 'Plataforma EAD');
define('TWO_FA_ALGORITHM', 'sha1');
define('TWO_FA_DIGITS', 6);
define('TWO_FA_PERIOD', 30);

// Configurações de Auditoria
define('AUDIT_ENABLED', true);
define('AUDIT_LOG_PATH', __DIR__ . '/../logs/audit.log');
define('AUDIT_EVENTS', [
    'USER_LOGIN',
    'USER_LOGOUT',
    'USER_CREATE',
    'USER_UPDATE',
    'USER_DELETE',
    'COURSE_CREATE',
    'COURSE_UPDATE',
    'COURSE_DELETE',
    'ENROLLMENT_CREATE',
    'ENROLLMENT_UPDATE',
    'ENROLLMENT_DELETE'
]);

// Configurações de Notificação de Segurança
define('SECURITY_NOTIFICATIONS_ENABLED', true);
define('NOTIFICATION_EMAIL', 'admin@plataforma.com');
define('NOTIFICATION_EVENTS', [
    'MULTIPLE_FAILED_LOGINS',
    'RATE_LIMIT_EXCEEDED',
    'SUSPICIOUS_ACTIVITY',
    'UNAUTHORIZED_ACCESS_ATTEMPT'
]);

// Configurações de Limpeza Automática
define('AUTO_CLEANUP_ENABLED', true);
define('CLEANUP_OLD_LOGS', true);
define('CLEANUP_OLD_SESSIONS', true);
define('CLEANUP_OLD_RATE_LIMITS', true);

// Configurações de Teste de Segurança
define('SECURITY_TESTING_ENABLED', DEBUG_MODE);
define('TEST_CSRF_PROTECTION', true);
define('TEST_XSS_PROTECTION', true);
define('TEST_SQL_INJECTION_PROTECTION', true);
define('TEST_RATE_LIMITING', true);

// Configurações de Desenvolvimento
if (DEBUG_MODE) {
    ini_set('display_errors', 1);
    ini_set('log_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    error_reporting(0);
}

// Configurações de Timezone
date_default_timezone_set('America/Sao_Paulo');

// Configurações de Charset
ini_set('default_charset', 'UTF-8');

// Configurações de Limite de Memória
ini_set('memory_limit', '256M');

// Configurações de Upload
ini_set('upload_max_filesize', '100M');
ini_set('post_max_size', '100M');
ini_set('max_execution_time', 300);
ini_set('max_input_time', 300);

// Configurações de Sessão Segura
if (session_status() == PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_secure', SECURE_COOKIES ? 1 : 0);
    ini_set('session.cookie_samesite', 'Strict');
    ini_set('session.use_strict_mode', 1);
    ini_set('session.gc_maxlifetime', SESSION_TIMEOUT);
    ini_set('session.gc_probability', 1);
    ini_set('session.gc_divisor', 100);
}
?>
