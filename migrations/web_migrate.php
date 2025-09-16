<?php
/**
 * Interface Web para Execução de Migrações
 * Permite executar migrações através do navegador
 */

require_once __DIR__ . '/../config/database.php';
require_once 'migrate.php';

// Verificar se o usuário está logado e é admin
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    die('Acesso negado. Apenas administradores podem executar migrações.');
}

$migrationManager = new MigrationManager();
$message = '';
$message_type = '';

// Processar ações
if ($_POST['action'] ?? false) {
    switch ($_POST['action']) {
        case 'run':
            ob_start();
            $migrationManager->runMigrations();
            $message = ob_get_clean();
            $message_type = 'success';
            break;
            
        case 'status':
            ob_start();
            $migrationManager->showStatus();
            $message = ob_get_clean();
            $message_type = 'info';
            break;
            
        case 'rollback':
            $filename = $_POST['filename'] ?? '';
            if ($filename) {
                ob_start();
                $migrationManager->rollbackMigration($filename);
                $message = ob_get_clean();
                $message_type = 'warning';
            } else {
                $message = 'Nome do arquivo não especificado.';
                $message_type = 'error';
            }
            break;
    }
}

// Obter status atual
ob_start();
$migrationManager->showStatus();
$status_output = ob_get_clean();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Migrações - Plataforma EAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .code-output {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
            padding: 1rem;
            font-family: 'Courier New', monospace;
            font-size: 0.875rem;
            white-space: pre-wrap;
            max-height: 400px;
            overflow-y: auto;
        }
        .migration-card {
            transition: transform 0.2s;
        }
        .migration-card:hover {
            transform: translateY(-2px);
        }
    </style>
</head>
<body class="bg-light">
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h3 mb-0">
                        <i class="fas fa-database me-2"></i>
                        Sistema de Migrações
                    </h1>
                    <a href="../admin/dashboard.php" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Voltar ao Dashboard
                    </a>
                </div>

                <?php if ($message): ?>
                <div class="alert alert-<?php echo $message_type === 'success' ? 'success' : ($message_type === 'error' ? 'danger' : 'info'); ?> alert-dismissible fade show" role="alert">
                    <div class="code-output"><?php echo htmlspecialchars($message); ?></div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>

                <div class="row">
                    <!-- Ações -->
                    <div class="col-md-4">
                        <div class="card migration-card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-cogs me-2"></i>Ações
                                </h5>
                            </div>
                            <div class="card-body">
                                <form method="POST" class="mb-3">
                                    <input type="hidden" name="action" value="run">
                                    <button type="submit" class="btn btn-primary w-100 mb-2">
                                        <i class="fas fa-play me-1"></i>Executar Migrações
                                    </button>
                                </form>

                                <form method="POST" class="mb-3">
                                    <input type="hidden" name="action" value="status">
                                    <button type="submit" class="btn btn-info w-100 mb-2">
                                        <i class="fas fa-info-circle me-1"></i>Ver Status
                                    </button>
                                </form>

                                <hr>

                                <form method="POST" onsubmit="return confirm('Tem certeza que deseja reverter esta migração?')">
                                    <input type="hidden" name="action" value="rollback">
                                    <div class="mb-3">
                                        <label for="filename" class="form-label">Reverter Migração:</label>
                                        <select class="form-select" name="filename" id="filename" required>
                                            <option value="">Selecione uma migração</option>
                                            <?php
                                            $available = $migrationManager->getAvailableMigrations();
                                            foreach ($available as $migration) {
                                                echo "<option value=\"$migration\">$migration</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <button type="submit" class="btn btn-warning w-100">
                                        <i class="fas fa-undo me-1"></i>Reverter
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="col-md-8">
                        <div class="card migration-card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-chart-bar me-2"></i>Status das Migrações
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="code-output"><?php echo htmlspecialchars($status_output); ?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Informações -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-info-circle me-2"></i>Informações
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6>Como funciona:</h6>
                                        <ul class="list-unstyled">
                                            <li><i class="fas fa-check text-success me-2"></i>O sistema verifica automaticamente quais migrações já foram executadas</li>
                                            <li><i class="fas fa-check text-success me-2"></i>Executa apenas as migrações pendentes</li>
                                            <li><i class="fas fa-check text-success me-2"></i>Registra o status de cada migração</li>
                                            <li><i class="fas fa-check text-success me-2"></i>Suporte a transações (rollback em caso de erro)</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <h6>Comandos via terminal:</h6>
                                        <div class="code-output"># Executar todas as migrações
php migrations/migrate.php run

# Ver status
php migrations/migrate.php status

# Reverter migração
php migrations/migrate.php rollback nome_arquivo.sql</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
