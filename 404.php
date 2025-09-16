<?php
// Página 404 personalizada para a Plataforma EAD
require_once 'config/session.php';

// Verificar se o usuário está logado para personalizar a navegação
$isLoggedIn = isLoggedIn();
$userType = $isLoggedIn ? $_SESSION['user_type'] : null;
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página não encontrada - Plataforma EAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .error-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            text-align: center;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .error-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 3rem 2rem;
            position: relative;
        }
        
        .error-code {
            font-size: 8rem;
            font-weight: 900;
            margin: 0;
            line-height: 1;
            text-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            opacity: 0.9;
        }
        
        .error-icon {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 3rem;
            opacity: 0.3;
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        .error-body {
            padding: 3rem 2rem;
        }
        
        .error-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 1rem;
        }
        
        .error-message {
            font-size: 1.2rem;
            color: #6c757d;
            margin-bottom: 2rem;
            line-height: 1.6;
        }
        
        .btn-home {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 50px;
            padding: 15px 30px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: white;
            text-decoration: none;
            display: inline-block;
            margin: 0 10px 10px 0;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }
        
        .btn-home:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
            color: white;
        }
        
        .btn-secondary {
            background: #6c757d;
            border: none;
            border-radius: 50px;
            padding: 15px 30px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: white;
            text-decoration: none;
            display: inline-block;
            margin: 0 10px 10px 0;
            transition: all 0.3s ease;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-2px);
            color: white;
        }
        
        .suggestions {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 2rem;
            margin-top: 2rem;
            text-align: left;
        }
        
        .suggestions h5 {
            color: #2c3e50;
            margin-bottom: 1rem;
            font-weight: 600;
        }
        
        .suggestions ul {
            margin: 0;
            padding-left: 1.5rem;
        }
        
        .suggestions li {
            margin-bottom: 0.5rem;
            color: #6c757d;
        }
        
        .suggestions li i {
            color: #667eea;
            margin-right: 0.5rem;
        }
        
        .floating-elements {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }
        
        .floating-element {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: floatAround 20s infinite linear;
        }
        
        .floating-element:nth-child(1) {
            width: 80px;
            height: 80px;
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }
        
        .floating-element:nth-child(2) {
            width: 120px;
            height: 120px;
            top: 60%;
            right: 10%;
            animation-delay: -7s;
        }
        
        .floating-element:nth-child(3) {
            width: 60px;
            height: 60px;
            top: 80%;
            left: 20%;
            animation-delay: -14s;
        }
        
        @keyframes floatAround {
            0% { transform: translateY(0px) rotate(0deg); }
            33% { transform: translateY(-30px) rotate(120deg); }
            66% { transform: translateY(15px) rotate(240deg); }
            100% { transform: translateY(0px) rotate(360deg); }
        }
        
        .breadcrumb {
            background: transparent;
            padding: 0;
            margin-bottom: 2rem;
        }
        
        .breadcrumb-item a {
            color: #667eea;
            text-decoration: none;
        }
        
        .breadcrumb-item a:hover {
            text-decoration: underline;
        }
        
        .breadcrumb-item.active {
            color: #6c757d;
        }
    </style>
</head>
<body>
    <!-- Elementos flutuantes de fundo -->
    <div class="floating-elements">
        <div class="floating-element"></div>
        <div class="floating-element"></div>
        <div class="floating-element"></div>
    </div>
    
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="error-container">
                    <div class="error-header">
                        <div class="error-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <h1 class="error-code">404</h1>
                        <h2 class="mb-0">Página não encontrada</h2>
                    </div>
                    
                    <div class="error-body">
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb justify-content-center">
                                <li class="breadcrumb-item">
                                    <a href="<?php echo $isLoggedIn ? 'dashboard.php' : 'login.php'; ?>">
                                        <i class="fas fa-home me-1"></i>Início
                                    </a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">Erro 404</li>
                            </ol>
                        </nav>
                        
                        <h3 class="error-title">Oops! Página não encontrada</h3>
                        <p class="error-message">
                            A página que você está procurando não existe ou foi movida. 
                            Verifique o endereço digitado ou use os links abaixo para navegar.
                        </p>
                        
                        <div class="d-flex flex-wrap justify-content-center">
                            <?php if ($isLoggedIn): ?>
                                <a href="dashboard.php" class="btn-home">
                                    <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                                </a>
                                <?php if ($userType === 'admin'): ?>
                                    <a href="admin/cursos.php" class="btn-secondary">
                                        <i class="fas fa-book me-2"></i>Cursos
                                    </a>
                                    <a href="admin/alunos.php" class="btn-secondary">
                                        <i class="fas fa-users me-2"></i>Alunos
                                    </a>
                                <?php else: ?>
                                    <a href="student/meus-cursos.php" class="btn-secondary">
                                        <i class="fas fa-book me-2"></i>Meus Cursos
                                    </a>
                                    <a href="student/cursos-disponiveis.php" class="btn-secondary">
                                        <i class="fas fa-plus me-2"></i>Novos Cursos
                                    </a>
                                <?php endif; ?>
                            <?php else: ?>
                                <a href="login.php" class="btn-home">
                                    <i class="fas fa-sign-in-alt me-2"></i>Fazer Login
                                </a>
                                <a href="index.php" class="btn-secondary">
                                    <i class="fas fa-home me-2"></i>Página Inicial
                                </a>
                            <?php endif; ?>
                        </div>
                        
                        <div class="suggestions">
                            <h5><i class="fas fa-lightbulb me-2"></i>O que você pode fazer:</h5>
                            <ul>
                                <li><i class="fas fa-check"></i>Verificar se o endereço foi digitado corretamente</li>
                                <li><i class="fas fa-check"></i>Usar o menu de navegação para encontrar o que procura</li>
                                <li><i class="fas fa-check"></i>Voltar à página anterior usando o botão do navegador</li>
                                <li><i class="fas fa-check"></i>Contatar o suporte se o problema persistir</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Adicionar efeito de digitação no título
        document.addEventListener('DOMContentLoaded', function() {
            const errorCode = document.querySelector('.error-code');
            const originalText = errorCode.textContent;
            errorCode.textContent = '';
            
            let i = 0;
            const typeWriter = () => {
                if (i < originalText.length) {
                    errorCode.textContent += originalText.charAt(i);
                    i++;
                    setTimeout(typeWriter, 100);
                }
            };
            
            setTimeout(typeWriter, 500);
        });
        
        // Adicionar efeito de hover nos botões
        document.querySelectorAll('.btn-home, .btn-secondary').forEach(button => {
            button.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-3px) scale(1.05)';
            });
            
            button.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });
    </script>
</body>
</html>
