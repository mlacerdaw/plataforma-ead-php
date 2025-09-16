<?php
require_once __DIR__ . '/../config/database.php';

class Notification {
    private $conn;
    private $notifications_table = "notificacoes";
    private $users_table = "usuarios";
    private $courses_table = "cursos";
    private $enrollments_table = "matriculas";

    public $id;
    public $usuario_id;
    public $titulo;
    public $mensagem;
    public $tipo;
    public $categoria;
    public $prioridade;
    public $data_criacao;
    public $data_envio;
    public $data_leitura;
    public $status;
    public $dados_extras;
    public $url_acao;
    public $icone;
    public $cor;
    public $ativo;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Criar notificação
    public function create() {
        $query = "INSERT INTO " . $this->notifications_table . " 
                  SET usuario_id=:usuario_id, titulo=:titulo, mensagem=:mensagem,
                      tipo=:tipo, categoria=:categoria, prioridade=:prioridade,
                      dados_extras=:dados_extras, url_acao=:url_acao, icone=:icone,
                      cor=:cor, ativo=:ativo";
        
        $stmt = $this->conn->prepare($query);
        
        $this->titulo = htmlspecialchars(strip_tags($this->titulo));
        $this->mensagem = htmlspecialchars(strip_tags($this->mensagem));
        $this->tipo = $this->tipo ?? 'info';
        $this->categoria = $this->categoria ?? 'sistema';
        $this->prioridade = $this->prioridade ?? 'normal';
        $this->dados_extras = $this->dados_extras ?? null;
        $this->url_acao = $this->url_acao ?? null;
        $this->icone = $this->icone ?? 'fas fa-bell';
        $this->cor = $this->cor ?? '#667eea';
        $this->ativo = $this->ativo ?? true;
        
        $stmt->bindParam(':usuario_id', $this->usuario_id);
        $stmt->bindParam(':titulo', $this->titulo);
        $stmt->bindParam(':mensagem', $this->mensagem);
        $stmt->bindParam(':tipo', $this->tipo);
        $stmt->bindParam(':categoria', $this->categoria);
        $stmt->bindParam(':prioridade', $this->prioridade);
        $stmt->bindParam(':dados_extras', $this->dados_extras);
        $stmt->bindParam(':url_acao', $this->url_acao);
        $stmt->bindParam(':icone', $this->icone);
        $stmt->bindParam(':cor', $this->cor);
        $stmt->bindParam(':ativo', $this->ativo);
        
        if($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    // Criar notificação para múltiplos usuários
    public function createMultiple($usuario_ids, $titulo, $mensagem, $options = []) {
        $success_count = 0;
        $errors = [];
        
        foreach ($usuario_ids as $usuario_id) {
            $this->usuario_id = $usuario_id;
            $this->titulo = $titulo;
            $this->mensagem = $mensagem;
            $this->tipo = $options['tipo'] ?? 'info';
            $this->categoria = $options['categoria'] ?? 'sistema';
            $this->prioridade = $options['prioridade'] ?? 'normal';
            $this->dados_extras = $options['dados_extras'] ?? null;
            $this->url_acao = $options['url_acao'] ?? null;
            $this->icone = $options['icone'] ?? 'fas fa-bell';
            $this->cor = $options['cor'] ?? '#667eea';
            $this->ativo = $options['ativo'] ?? true;
            
            if ($this->create()) {
                $success_count++;
            } else {
                $errors[] = "Erro ao criar notificação para usuário ID: $usuario_id";
            }
        }
        
        return [
            'success_count' => $success_count,
            'total_count' => count($usuario_ids),
            'errors' => $errors
        ];
    }

    // Listar notificações do usuário
    public function getUserNotifications($usuario_id, $limit = 20, $offset = 0) {
        $query = "SELECT * FROM " . $this->notifications_table . " 
                  WHERE usuario_id = :usuario_id AND ativo = 1
                  ORDER BY prioridade DESC, data_criacao DESC
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':usuario_id', $usuario_id);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt;
    }

    // Obter notificações não lidas
    public function getUnreadNotifications($usuario_id) {
        $query = "SELECT COUNT(*) as total FROM " . $this->notifications_table . " 
                  WHERE usuario_id = :usuario_id AND status = 'nao_lida' AND ativo = 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':usuario_id', $usuario_id);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }

    // Marcar notificação como lida
    public function markAsRead($notification_id, $usuario_id) {
        $query = "UPDATE " . $this->notifications_table . " 
                  SET status = 'lida', data_leitura = NOW() 
                  WHERE id = :id AND usuario_id = :usuario_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $notification_id);
        $stmt->bindParam(':usuario_id', $usuario_id);
        
        return $stmt->execute();
    }

    // Marcar todas as notificações como lidas
    public function markAllAsRead($usuario_id) {
        $query = "UPDATE " . $this->notifications_table . " 
                  SET status = 'lida', data_leitura = NOW() 
                  WHERE usuario_id = :usuario_id AND status = 'nao_lida' AND ativo = 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':usuario_id', $usuario_id);
        
        return $stmt->execute();
    }

    // Deletar notificação
    public function delete($notification_id, $usuario_id) {
        $query = "UPDATE " . $this->notifications_table . " 
                  SET ativo = 0 
                  WHERE id = :id AND usuario_id = :usuario_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $notification_id);
        $stmt->bindParam(':usuario_id', $usuario_id);
        
        return $stmt->execute();
    }

    // Deletar notificações antigas
    public function deleteOldNotifications($days = 30) {
        $query = "UPDATE " . $this->notifications_table . " 
                  SET ativo = 0 
                  WHERE data_criacao < DATE_SUB(NOW(), INTERVAL :days DAY) 
                  AND status = 'lida'";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':days', $days, PDO::PARAM_INT);
        
        return $stmt->execute();
    }

    // Enviar notificação por email
    public function sendEmailNotification($usuario_id, $titulo, $mensagem, $options = []) {
        // Obter dados do usuário
        $user_query = "SELECT nome, email FROM " . $this->users_table . " WHERE id = :usuario_id";
        $user_stmt = $this->conn->prepare($user_query);
        $user_stmt->bindParam(':usuario_id', $usuario_id);
        $user_stmt->execute();
        
        if ($user_stmt->rowCount() > 0) {
            $user = $user_stmt->fetch(PDO::FETCH_ASSOC);
            
            $subject = $options['subject'] ?? $titulo;
            $email_message = $this->buildEmailTemplate($user['nome'], $titulo, $mensagem, $options);
            $headers = $this->buildEmailHeaders();
            
            return mail($user['email'], $subject, $email_message, $headers);
        }
        
        return false;
    }

    // Construir template de email
    private function buildEmailTemplate($nome, $titulo, $mensagem, $options = []) {
        $logo_url = $options['logo_url'] ?? 'https://plataforma-ead.com/assets/images/logo.png';
        $site_url = $options['site_url'] ?? 'https://plataforma-ead.com';
        $action_url = $options['action_url'] ?? $site_url;
        $action_text = $options['action_text'] ?? 'Acessar Plataforma';
        
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>$titulo</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; text-align: center; }
                .content { background: #f8f9fa; padding: 30px; }
                .message { background: white; padding: 20px; border-radius: 8px; margin: 20px 0; }
                .button { display: inline-block; background: #667eea; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; margin: 20px 0; }
                .footer { text-align: center; padding: 20px; color: #666; font-size: 14px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Plataforma EAD</h1>
                    <p>Sistema de Ensino a Distância</p>
                </div>
                <div class='content'>
                    <h2>Olá, $nome!</h2>
                    <div class='message'>
                        <h3>$titulo</h3>
                        <p>$mensagem</p>
                    </div>
                    <a href='$action_url' class='button'>$action_text</a>
                </div>
                <div class='footer'>
                    <p>Esta é uma mensagem automática do sistema. Não responda este email.</p>
                    <p>Plataforma EAD - <a href='$site_url'>$site_url</a></p>
                </div>
            </div>
        </body>
        </html>";
    }

    // Construir headers do email
    private function buildEmailHeaders() {
        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        $headers .= "From: Plataforma EAD <noreply@plataforma-ead.com>\r\n";
        $headers .= "Reply-To: suporte@plataforma-ead.com\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
        
        return $headers;
    }

    // Notificações automáticas do sistema
    public function sendSystemNotification($tipo, $dados) {
        switch ($tipo) {
            case 'curso_concluido':
                return $this->notifyCourseCompleted($dados);
            case 'nova_aula':
                return $this->notifyNewLesson($dados);
            case 'nova_matricula':
                return $this->notifyNewEnrollment($dados);
            case 'certificado_emitido':
                return $this->notifyCertificateIssued($dados);
            case 'quiz_disponivel':
                return $this->notifyQuizAvailable($dados);
            case 'lembrete_estudo':
                return $this->notifyStudyReminder($dados);
            default:
                return false;
        }
    }

    // Notificar conclusão de curso
    private function notifyCourseCompleted($dados) {
        $this->usuario_id = $dados['aluno_id'];
        $this->titulo = 'Parabéns! Curso Concluído';
        $this->mensagem = "Você concluiu o curso '{$dados['curso_titulo']}' com sucesso!";
        $this->tipo = 'success';
        $this->categoria = 'curso';
        $this->prioridade = 'alta';
        $this->url_acao = "student/certificados.php";
        $this->icone = 'fas fa-trophy';
        $this->cor = '#28a745';
        
        $notification_id = $this->create();
        
        // Enviar email
        $this->sendEmailNotification(
            $dados['aluno_id'],
            $this->titulo,
            $this->mensagem,
            [
                'action_url' => 'https://plataforma-ead.com/student/certificados.php',
                'action_text' => 'Ver Certificados'
            ]
        );
        
        return $notification_id;
    }

    // Notificar nova aula
    private function notifyNewLesson($dados) {
        $this->usuario_id = $dados['aluno_id'];
        $this->titulo = 'Nova Aula Disponível';
        $this->mensagem = "Uma nova aula foi adicionada ao curso '{$dados['curso_titulo']}': {$dados['aula_titulo']}";
        $this->tipo = 'info';
        $this->categoria = 'aula';
        $this->prioridade = 'normal';
        $this->url_acao = "student/curso.php?id={$dados['curso_id']}";
        $this->icone = 'fas fa-play';
        $this->cor = '#17a2b8';
        
        return $this->create();
    }

    // Notificar nova matrícula
    private function notifyNewEnrollment($dados) {
        $this->usuario_id = $dados['aluno_id'];
        $this->titulo = 'Matrícula Realizada';
        $this->mensagem = "Sua matrícula no curso '{$dados['curso_titulo']}' foi realizada com sucesso!";
        $this->tipo = 'success';
        $this->categoria = 'matricula';
        $this->prioridade = 'alta';
        $this->url_acao = "student/meus-cursos.php";
        $this->icone = 'fas fa-user-plus';
        $this->cor = '#28a745';
        
        $notification_id = $this->create();
        
        // Enviar email
        $this->sendEmailNotification(
            $dados['aluno_id'],
            $this->titulo,
            $this->mensagem,
            [
                'action_url' => 'https://plataforma-ead.com/student/meus-cursos.php',
                'action_text' => 'Ver Meus Cursos'
            ]
        );
        
        return $notification_id;
    }

    // Notificar certificado emitido
    private function notifyCertificateIssued($dados) {
        $this->usuario_id = $dados['aluno_id'];
        $this->titulo = 'Certificado Emitido';
        $this->mensagem = "Seu certificado do curso '{$dados['curso_titulo']}' foi emitido e está disponível para download!";
        $this->tipo = 'success';
        $this->categoria = 'certificado';
        $this->prioridade = 'alta';
        $this->url_acao = "student/certificados.php";
        $this->icone = 'fas fa-certificate';
        $this->cor = '#ffc107';
        
        $notification_id = $this->create();
        
        // Enviar email
        $this->sendEmailNotification(
            $dados['aluno_id'],
            $this->titulo,
            $this->mensagem,
            [
                'action_url' => 'https://plataforma-ead.com/student/certificados.php',
                'action_text' => 'Baixar Certificado'
            ]
        );
        
        return $notification_id;
    }

    // Notificar quiz disponível
    private function notifyQuizAvailable($dados) {
        $this->usuario_id = $dados['aluno_id'];
        $this->titulo = 'Nova Avaliação Disponível';
        $this->mensagem = "Uma nova avaliação está disponível no curso '{$dados['curso_titulo']}': {$dados['quiz_titulo']}";
        $this->tipo = 'warning';
        $this->categoria = 'quiz';
        $this->prioridade = 'normal';
        $this->url_acao = "student/quiz.php?id={$dados['quiz_id']}";
        $this->icone = 'fas fa-question-circle';
        $this->cor = '#ffc107';
        
        return $this->create();
    }

    // Notificar lembrete de estudo
    private function notifyStudyReminder($dados) {
        $this->usuario_id = $dados['aluno_id'];
        $this->titulo = 'Lembrete de Estudo';
        $this->mensagem = "Você tem cursos em andamento. Que tal continuar seus estudos?";
        $this->tipo = 'info';
        $this->categoria = 'lembrete';
        $this->prioridade = 'baixa';
        $this->url_acao = "student/meus-cursos.php";
        $this->icone = 'fas fa-book';
        $this->cor = '#6c757d';
        
        return $this->create();
    }

    // Obter estatísticas de notificações
    public function getStats($usuario_id = null) {
        $where_clause = $usuario_id ? "WHERE usuario_id = :usuario_id" : "";
        
        $query = "SELECT 
                    COUNT(*) as total_notificacoes,
                    COUNT(CASE WHEN status = 'nao_lida' THEN 1 END) as nao_lidas,
                    COUNT(CASE WHEN status = 'lida' THEN 1 END) as lidas,
                    COUNT(CASE WHEN prioridade = 'alta' THEN 1 END) as alta_prioridade,
                    COUNT(CASE WHEN data_criacao >= DATE_SUB(NOW(), INTERVAL 7 DAY) THEN 1 END) as ultima_semana
                  FROM " . $this->notifications_table . " 
                  " . $where_clause . " AND ativo = 1";
        
        $stmt = $this->conn->prepare($query);
        if ($usuario_id) {
            $stmt->bindParam(':usuario_id', $usuario_id);
        }
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Obter notificações por categoria
    public function getNotificationsByCategory($usuario_id, $categoria) {
        $query = "SELECT * FROM " . $this->notifications_table . " 
                  WHERE usuario_id = :usuario_id AND categoria = :categoria AND ativo = 1
                  ORDER BY data_criacao DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':usuario_id', $usuario_id);
        $stmt->bindParam(':categoria', $categoria);
        $stmt->execute();
        
        return $stmt;
    }

    // Buscar notificações
    public function searchNotifications($usuario_id, $search_term) {
        $query = "SELECT * FROM " . $this->notifications_table . " 
                  WHERE usuario_id = :usuario_id AND ativo = 1
                  AND (titulo LIKE :search OR mensagem LIKE :search)
                  ORDER BY data_criacao DESC";
        
        $stmt = $this->conn->prepare($query);
        $search_param = "%$search_term%";
        $stmt->bindParam(':usuario_id', $usuario_id);
        $stmt->bindParam(':search', $search_param);
        $stmt->execute();
        
        return $stmt;
    }
}
?>
