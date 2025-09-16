<?php
require_once 'config/database.php';
require_once 'config/session.php';
require_once 'classes/User.php';
require_once 'classes/Security.php';

// Headers de segurança
Security::setSecurityHeaders();

// Se já estiver logado, redirecionar
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

$error_message = '';

if ($_POST) {
    // Verificação CSRF
    if (!Security::verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        Security::logSecurityEvent('CSRF_TOKEN_INVALID', ['ip' => $_SERVER['REMOTE_ADDR']]);
        $error_message = 'Token de segurança inválido. Tente novamente.';
    } else {
        // Rate limiting
        $client_ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        if (!Security::checkRateLimit($client_ip, 5, 300)) { // 5 tentativas em 5 minutos
            Security::logSecurityEvent('RATE_LIMIT_EXCEEDED', ['ip' => $client_ip]);
            $error_message = 'Muitas tentativas de login. Tente novamente em 5 minutos.';
        } else {
            $database = new Database();
            $db = $database->getConnection();
            $user = new User($db);
            
            // Sanitização de entrada
            $email = Security::sanitizeInput($_POST['email'] ?? '', 'email');
            $senha = $_POST['senha'] ?? '';
            
            // Validação de entrada
            if (!Security::validateInput($email, 'email', true) || !Security::validateInput($senha, 'password', true)) {
                $error_message = 'Dados de entrada inválidos!';
            } else {
                if ($user->login($email, $senha)) {
                    // Log de login bem-sucedido
                    Security::logSecurityEvent('LOGIN_SUCCESS', [
                        'user_id' => $user->id,
                        'email' => $email,
                        'ip' => $client_ip
                    ]);
                    
                    $_SESSION['user_id'] = $user->id;
                    $_SESSION['user_name'] = $user->nome;
                    $_SESSION['user_email'] = $user->email;
                    $_SESSION['user_type'] = $user->tipo;
                    
                    header('Location: dashboard.php');
                    exit();
                } else {
                    // Log de tentativa de login falhada
                    Security::logSecurityEvent('LOGIN_FAILED', [
                        'email' => $email,
                        'ip' => $client_ip
                    ]);
                    $error_message = 'Email ou senha incorretos!';
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Plataforma EAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/modern-theme.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: var(--font-primary);
        }
        .login-container {
            position: relative;
            z-index: 1;
        }
        .login-card {
            background: var(--bg-card);
            border-radius: var(--radius-2xl);
            box-shadow: var(--shadow-2xl);
            overflow: hidden;
            border: 1px solid var(--border-color);
            backdrop-filter: blur(10px);
        }
        .login-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: var(--text-inverse);
            padding: var(--spacing-2xl);
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .login-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }
        .login-header h3 {
            font-family: var(--font-heading);
            font-weight: 700;
            margin-bottom: var(--spacing-sm);
            position: relative;
            z-index: 1;
        }
        .login-header p {
            margin-bottom: 0;
            position: relative;
            z-index: 1;
            opacity: 0.9;
        }
        .login-body {
            padding: var(--spacing-2xl);
        }
        .form-floating {
            margin-bottom: var(--spacing-lg);
        }
        .form-floating .form-control {
            border-radius: var(--radius-lg);
            border: 2px solid var(--border-color);
            padding: var(--spacing-md);
            background-color: var(--bg-primary);
            color: var(--text-primary);
            transition: all var(--transition-fast);
        }
        .form-floating .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
            outline: none;
        }
        .form-floating label {
            color: var(--text-secondary);
            font-weight: 500;
        }
        .btn-login {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            border: none;
            border-radius: var(--radius-lg);
            padding: var(--spacing-md);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-inverse);
            transition: all var(--transition-normal);
            position: relative;
            overflow: hidden;
        }
        .btn-login::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }
        .btn-login:hover::before {
            width: 300px;
            height: 300px;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
            color: var(--text-inverse);
        }
        .demo-accounts {
            background: var(--bg-tertiary);
            border-radius: var(--radius-lg);
            padding: var(--spacing-lg);
            margin-top: var(--spacing-lg);
            border: 1px solid var(--border-light);
        }
        .demo-accounts h6 {
            color: var(--text-primary);
            font-weight: 600;
            margin-bottom: var(--spacing-sm);
        }
        .demo-accounts small {
            color: var(--text-secondary);
            line-height: 1.6;
        }
        .floating-shapes {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
        }
        .shape {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float-shape 20s infinite linear;
        }
        .shape:nth-child(1) {
            width: 80px;
            height: 80px;
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }
        .shape:nth-child(2) {
            width: 120px;
            height: 120px;
            top: 60%;
            right: 10%;
            animation-delay: 5s;
        }
        .shape:nth-child(3) {
            width: 60px;
            height: 60px;
            bottom: 20%;
            left: 20%;
            animation-delay: 10s;
        }
        @keyframes float-shape {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            33% { transform: translateY(-30px) rotate(120deg); }
            66% { transform: translateY(30px) rotate(240deg); }
        }
    </style>
</head>
<body>
    <!-- Floating Shapes Background -->
    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>

    <div class="container login-container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="login-card fade-in">
                    <div class="login-header">
                        <h3><i class="fas fa-graduation-cap me-2"></i>Plataforma EAD</h3>
                        <p class="mb-0">Faça login para acessar sua conta</p>
                    </div>
                    <div class="login-body">
                        <?php if ($error_message): ?>
                            <div class="alert alert-danger" role="alert">
                                <i class="fas fa-exclamation-triangle me-2"></i><?php echo $error_message; ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <input type="hidden" name="csrf_token" value="<?php echo Security::generateCSRFToken(); ?>">
                            
                            <div class="form-floating">
                                <input type="email" class="form-control" id="email" name="email" placeholder="Email" required>
                                <label for="email"><i class="fas fa-envelope me-2"></i>Email</label>
                            </div>
                            
                            <div class="form-floating">
                                <input type="password" class="form-control" id="senha" name="senha" placeholder="Senha" required>
                                <label for="senha"><i class="fas fa-lock me-2"></i>Senha</label>
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-login w-100">
                                <i class="fas fa-sign-in-alt me-2"></i>Entrar
                            </button>
                        </form>
                        
                        <div class="demo-accounts">
                            <h6><i class="fas fa-info-circle me-2"></i>Contas Demo:</h6>
                            <small>
                                <strong>Admin:</strong> admin@plataforma.com / password<br>
                                <strong>Aluno:</strong> aluno@demo.com / password
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/theme-toggle.js"></script>
</body>
</html>
