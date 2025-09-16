# 🔒 SEGURANÇA - Plataforma EAD

## 📋 Visão Geral

Este documento descreve as implementações de segurança implementadas na Plataforma EAD, incluindo proteções contra as principais vulnerabilidades web.

---

## 🛡️ PROTEÇÕES IMPLEMENTADAS

### 1. **Proteção CSRF (Cross-Site Request Forgery)**
- ✅ **Token CSRF único** para cada sessão
- ✅ **Verificação automática** em todos os formulários
- ✅ **Regeneração de token** a cada requisição
- ✅ **Log de tentativas inválidas**

**Como usar:**
```php
// Em formulários
<?php echo csrf_field(); ?>

// Verificação manual
if (!Security::verifyCSRFToken($_POST['csrf_token'])) {
    die('Token inválido');
}
```

### 2. **Proteção XSS (Cross-Site Scripting)**
- ✅ **Sanitização automática** de todos os inputs
- ✅ **Escape de caracteres HTML** na exibição
- ✅ **Validação de tipos de dados**
- ✅ **Headers de segurança** (X-XSS-Protection)

**Como usar:**
```php
// Sanitizar entrada
$nome = Security::sanitizeInput($_POST['nome'], 'string');

// Exibir dados seguramente
echo safe_output($dados_usuario);
```

### 3. **Prevenção SQL Injection**
- ✅ **Prepared Statements** em todas as consultas
- ✅ **Validação de parâmetros** antes das queries
- ✅ **Detecção de padrões maliciosos**
- ✅ **Log de tentativas de SQL injection**

**Exemplo seguro:**
```php
$stmt = $db->prepare("SELECT * FROM usuarios WHERE email = :email");
$stmt->bindParam(':email', $email);
$stmt->execute();
```

### 4. **Rate Limiting**
- ✅ **Limite de tentativas de login** (5 em 5 minutos)
- ✅ **Limite para APIs** (100 em 1 hora)
- ✅ **Limite por IP** e por usuário
- ✅ **Log de excedências**

**Configuração:**
```php
// Verificar rate limit
if (!Security::checkRateLimit($ip, 5, 300)) {
    die('Muitas tentativas');
}
```

---

## 🔧 ARQUIVOS DE SEGURANÇA

### Classes Principais
- `classes/Security.php` - Classe principal de segurança
- `middleware/security_middleware.php` - Middleware de proteção
- `helpers/security_helpers.php` - Funções auxiliares

### Configurações
- `config/security_config.php` - Configurações de segurança
- `config/session.php` - Configurações de sessão segura

### Exemplos
- `examples/secure_form_example.php` - Exemplo de formulário seguro

---

## ⚙️ CONFIGURAÇÕES

### Rate Limiting
```php
define('RATE_LIMIT_LOGIN_ATTEMPTS', 5);
define('RATE_LIMIT_LOGIN_WINDOW', 300); // 5 minutos
define('RATE_LIMIT_API_ATTEMPTS', 100);
define('RATE_LIMIT_API_WINDOW', 3600); // 1 hora
```

### Sessão Segura
```php
define('SESSION_TIMEOUT', 1800); // 30 minutos
define('SESSION_REGENERATE_INTERVAL', 300); // 5 minutos
```

### Upload de Arquivos
```php
define('MAX_FILE_SIZE', 5242880); // 5MB
define('ALLOWED_FILE_TYPES', ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx']);
```

---

## 📊 LOGS DE SEGURANÇA

### Eventos Monitorados
- `LOGIN_SUCCESS` - Login bem-sucedido
- `LOGIN_FAILED` - Tentativa de login falhada
- `CSRF_TOKEN_INVALID` - Token CSRF inválido
- `RATE_LIMIT_EXCEEDED` - Rate limit excedido
- `SQL_INJECTION_ATTEMPT` - Tentativa de SQL injection
- `XSS_ATTEMPT` - Tentativa de XSS
- `UNAUTHORIZED_ACCESS` - Acesso não autorizado

### Localização dos Logs
- `logs/security.log` - Logs de segurança
- `logs/audit.log` - Logs de auditoria

---

## 🚀 COMO USAR

### 1. Incluir Middleware
```php
require_once 'middleware/security_middleware.php';
```

### 2. Formulários Seguros
```php
<form method="POST">
    <?php echo csrf_field(); ?>
    <!-- campos do formulário -->
</form>
```

### 3. Validação de Dados
```php
$email = safe_input($_POST['email'], 'email');
if (!validate_input($email, 'email', true)) {
    die('Email inválido');
}
```

### 4. Exibição Segura
```php
echo safe_output($dados_usuario);
```

---

## 🔍 MONITORAMENTO

### Headers de Segurança
- `X-Frame-Options: DENY`
- `X-Content-Type-Options: nosniff`
- `X-XSS-Protection: 1; mode=block`
- `Referrer-Policy: strict-origin-when-cross-origin`
- `Content-Security-Policy: default-src 'self'...`

### Verificações Automáticas
- Detecção de padrões SQL injection
- Detecção de scripts XSS
- Verificação de rate limiting
- Validação de uploads
- Log de todas as ações

---

## ⚠️ ALERTAS DE SEGURANÇA

### Configurações de Alerta
```php
define('ALERT_ON_FAILED_LOGINS', 10);
define('ALERT_ON_RATE_LIMIT', 5);
define('SECURITY_NOTIFICATIONS_ENABLED', true);
```

### Notificações
- Email para admin em caso de múltiplas tentativas
- Log de atividades suspeitas
- Monitoramento de IPs bloqueados

---

## 🛠️ MANUTENÇÃO

### Limpeza Automática
- Rotação de logs quando excedem 10MB
- Remoção de logs antigos (30 dias)
- Limpeza de sessões expiradas
- Limpeza de dados de rate limiting

### Backup de Segurança
- Backup automático de logs
- Retenção de 30 dias
- Criptografia de dados sensíveis

---

## 📈 MELHORIAS FUTURAS

### Próximas Implementações
- [ ] Two-Factor Authentication (2FA)
- [ ] Criptografia de dados sensíveis
- [ ] Geolocalização e bloqueio por país
- [ ] Análise de comportamento suspeito
- [ ] Integração com sistemas de monitoramento

### Configurações Avançadas
- [ ] Whitelist de IPs para admin
- [ ] Políticas de senha mais rigorosas
- [ ] Auditoria completa de ações
- [ ] Relatórios de segurança automáticos

---

## 🔐 BOAS PRÁTICAS

### Para Desenvolvedores
1. **Sempre use** as funções de sanitização
2. **Nunca confie** em dados do usuário
3. **Valide** todos os inputs
4. **Use prepared statements** para SQL
5. **Monitore** os logs regularmente

### Para Administradores
1. **Revise** os logs de segurança diariamente
2. **Configure** alertas apropriados
3. **Mantenha** o sistema atualizado
4. **Faça backup** regular dos logs
5. **Teste** as proteções periodicamente

---

## 📞 SUPORTE

### Em Caso de Problemas
1. Verifique os logs de segurança
2. Consulte este documento
3. Teste com o arquivo de exemplo
4. Entre em contato com o suporte técnico

### Arquivos de Teste
- `examples/secure_form_example.php` - Teste de formulário
- `teste-conexao.php` - Teste de conexão
- `teste-final.php` - Teste geral do sistema

---

**⚠️ IMPORTANTE:** Este sistema de segurança deve ser testado regularmente e mantido atualizado para garantir a proteção contínua da plataforma.
