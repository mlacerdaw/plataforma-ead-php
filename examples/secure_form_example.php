<?php
/**
 * Exemplo de Formulário Seguro - Plataforma EAD
 * Demonstra como implementar todas as proteções de segurança em um formulário
 */

// Incluir middleware de segurança
require_once __DIR__ . '/../middleware/security_middleware.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../helpers/security_helpers.php';

// Verificar se está logado
requireLogin();

$success_message = '';
$error_message = '';

// Processar formulário
if ($_POST) {
    try {
        // Verificar CSRF token
        verify_csrf();
        
        // Sanitizar dados de entrada
        $nome = safe_input($_POST['nome'] ?? '', 'string');
        $email = safe_input($_POST['email'] ?? '', 'email');
        $telefone = safe_input($_POST['telefone'] ?? '', 'string');
        $mensagem = safe_input($_POST['mensagem'] ?? '', 'string');
        
        // Validar dados
        $errors = [];
        
        if (!validate_input($nome, 'string', true)) {
            $errors[] = 'Nome é obrigatório';
        }
        
        if (!validate_input($email, 'email', true)) {
            $errors[] = 'Email inválido';
        }
        
        if (!validate_input($telefone, 'string', false)) {
            $errors[] = 'Telefone inválido';
        }
        
        if (!validate_input($mensagem, 'string', true)) {
            $errors[] = 'Mensagem é obrigatória';
        }
        
        // Verificar upload de arquivo se houver
        if (isset($_FILES['anexo']) && $_FILES['anexo']['error'] === UPLOAD_ERR_OK) {
            $upload_result = SecurityMiddleware::validateFileUpload($_FILES['anexo']);
            if (!$upload_result['success']) {
                $errors[] = $upload_result['message'];
            }
        }
        
        if (empty($errors)) {
            // Processar dados seguramente
            $data = [
                'nome' => $nome,
                'email' => $email,
                'telefone' => $telefone,
                'mensagem' => $mensagem,
                'user_id' => $_SESSION['user_id'],
                'ip' => $_SERVER['REMOTE_ADDR'],
                'timestamp' => date('Y-m-d H:i:s')
            ];
            
            // Log da ação
            Security::logSecurityEvent('FORM_SUBMISSION', [
                'form' => 'contact',
                'user_id' => $_SESSION['user_id'],
                'ip' => $_SERVER['REMOTE_ADDR']
            ]);
            
            $success_message = 'Formulário enviado com sucesso!';
            
        } else {
            $error_message = implode('<br>', $errors);
        }
        
    } catch (Exception $e) {
        Security::logSecurityEvent('FORM_ERROR', [
            'error' => $e->getMessage(),
            'user_id' => $_SESSION['user_id'],
            'ip' => $_SERVER['REMOTE_ADDR']
        ]);
        $error_message = 'Erro ao processar formulário. Tente novamente.';
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulário Seguro - Plataforma EAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 2rem 0;
        }
        .form-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            padding: 2rem;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="form-container">
                    <h2 class="text-center mb-4">
                        <i class="fas fa-shield-alt me-2"></i>Formulário Seguro
                    </h2>
                    
                    <?php if ($success_message): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i><?php echo safe_output($success_message); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($error_message): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i><?php echo $error_message; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" enctype="multipart/form-data" novalidate>
                        <?php echo csrf_field(); ?>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nome" class="form-label">
                                    <i class="fas fa-user me-1"></i>Nome Completo *
                                </label>
                                <input type="text" 
                                       class="form-control" 
                                       id="nome" 
                                       name="nome" 
                                       value="<?php echo safe_output($_POST['nome'] ?? ''); ?>"
                                       required 
                                       maxlength="255">
                                <div class="invalid-feedback">
                                    Por favor, forneça um nome válido.
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">
                                    <i class="fas fa-envelope me-1"></i>Email *
                                </label>
                                <input type="email" 
                                       class="form-control" 
                                       id="email" 
                                       name="email" 
                                       value="<?php echo safe_output($_POST['email'] ?? ''); ?>"
                                       required 
                                       maxlength="255">
                                <div class="invalid-feedback">
                                    Por favor, forneça um email válido.
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="telefone" class="form-label">
                                <i class="fas fa-phone me-1"></i>Telefone
                            </label>
                            <input type="tel" 
                                   class="form-control" 
                                   id="telefone" 
                                   name="telefone" 
                                   value="<?php echo safe_output($_POST['telefone'] ?? ''); ?>"
                                   maxlength="20">
                        </div>
                        
                        <div class="mb-3">
                            <label for="mensagem" class="form-label">
                                <i class="fas fa-comment me-1"></i>Mensagem *
                            </label>
                            <textarea class="form-control" 
                                      id="mensagem" 
                                      name="mensagem" 
                                      rows="5" 
                                      required 
                                      maxlength="1000"><?php echo safe_output($_POST['mensagem'] ?? ''); ?></textarea>
                            <div class="invalid-feedback">
                                Por favor, forneça uma mensagem.
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="anexo" class="form-label">
                                <i class="fas fa-paperclip me-1"></i>Anexo (opcional)
                            </label>
                            <input type="file" 
                                   class="form-control" 
                                   id="anexo" 
                                   name="anexo" 
                                   accept=".jpg,.jpeg,.png,.gif,.pdf,.doc,.docx">
                            <div class="form-text">
                                Formatos permitidos: JPG, PNG, GIF, PDF, DOC, DOCX (máx. 5MB)
                            </div>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-paper-plane me-2"></i>Enviar Formulário
                            </button>
                        </div>
                    </form>
                    
                    <div class="mt-4 text-center">
                        <small class="text-muted">
                            <i class="fas fa-shield-alt me-1"></i>
                            Este formulário está protegido contra CSRF, XSS e SQL Injection
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Validação client-side
        (function() {
            'use strict';
            
            const forms = document.querySelectorAll('form');
            
            Array.from(forms).forEach(form => {
                form.addEventListener('submit', function(event) {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    
                    form.classList.add('was-validated');
                }, false);
            });
        })();
    </script>
</body>
</html>
