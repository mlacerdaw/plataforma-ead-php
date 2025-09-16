<?php
/**
 * PÁGINA INICIAL - PLATAFORMA EAD
 * Página inicial simples sem roteamento de URLs amigáveis
 */
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plataforma EAD - Página Inicial</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.4);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card">
                    <div class="card-body text-center p-5">
                        <div class="mb-4">
                            <i class="fas fa-graduation-cap fa-4x text-primary mb-3"></i>
                            <h1 class="card-title">Plataforma EAD</h1>
                            <p class="card-text text-muted">Sistema de Ensino a Distância</p>
                        </div>
                        
                        <div class="mb-4">
                            <h5>Bem-vindo à Plataforma EAD!</h5>
                            <p>Escolha uma das opções abaixo para continuar:</p>
                        </div>
                        
                        <div class="d-grid gap-3">
                            <a href="login.php" class="btn btn-primary btn-lg">
                                <i class="fas fa-sign-in-alt me-2"></i>Fazer Login
                            </a>
                            
                            <div class="row">
                                <div class="col-6">
                                    <a href="admin/dashboard.php" class="btn btn-outline-primary">
                                        <i class="fas fa-user-shield me-2"></i>Admin
                                    </a>
                                </div>
                                <div class="col-6">
                                    <a href="student/dashboard.php" class="btn btn-outline-primary">
                                        <i class="fas fa-user-graduate me-2"></i>Aluno
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <hr class="my-4">
                        
                        <div class="row text-center">
                            <div class="col-4">
                                <a href="test_simple.php" class="text-decoration-none">
                                    <i class="fas fa-cog fa-2x text-muted mb-2"></i>
                                    <div class="small">Teste Simples</div>
                                </a>
                            </div>
                            <div class="col-4">
                                <a href="test_routing.php" class="text-decoration-none">
                                    <i class="fas fa-route fa-2x text-muted mb-2"></i>
                                    <div class="small">Teste Roteamento</div>
                                </a>
                            </div>
                            <div class="col-4">
                                <a href="test_urls.php" class="text-decoration-none">
                                    <i class="fas fa-link fa-2x text-muted mb-2"></i>
                                    <div class="small">Teste URLs</div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>