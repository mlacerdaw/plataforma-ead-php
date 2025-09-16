-- Sistema de Notificações
-- Adiciona tabelas para sistema completo de notificações

-- Tabela de notificações
CREATE TABLE IF NOT EXISTS notificacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    titulo VARCHAR(255) NOT NULL,
    mensagem TEXT NOT NULL,
    tipo ENUM('info', 'success', 'warning', 'error') DEFAULT 'info',
    categoria ENUM('sistema', 'curso', 'aula', 'matricula', 'certificado', 'quiz', 'lembrete') DEFAULT 'sistema',
    prioridade ENUM('baixa', 'normal', 'alta') DEFAULT 'normal',
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_envio TIMESTAMP NULL,
    data_leitura TIMESTAMP NULL,
    status ENUM('nao_lida', 'lida', 'arquivada') DEFAULT 'nao_lida',
    dados_extras JSON DEFAULT NULL,
    url_acao VARCHAR(500) DEFAULT NULL,
    icone VARCHAR(50) DEFAULT 'fas fa-bell',
    cor VARCHAR(7) DEFAULT '#667eea',
    ativo BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    INDEX idx_usuario_id (usuario_id),
    INDEX idx_status (status),
    INDEX idx_categoria (categoria),
    INDEX idx_prioridade (prioridade),
    INDEX idx_data_criacao (data_criacao),
    INDEX idx_usuario_status (usuario_id, status)
);

-- Tabela de configurações de notificação por usuário
CREATE TABLE IF NOT EXISTS notificacao_configuracoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    categoria VARCHAR(50) NOT NULL,
    email_ativo BOOLEAN DEFAULT TRUE,
    push_ativo BOOLEAN DEFAULT TRUE,
    in_app_ativo BOOLEAN DEFAULT TRUE,
    data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    UNIQUE KEY unique_usuario_categoria (usuario_id, categoria)
);

-- Tabela de templates de notificação
CREATE TABLE IF NOT EXISTS notificacao_templates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    categoria VARCHAR(50) NOT NULL,
    titulo_template VARCHAR(255) NOT NULL,
    mensagem_template TEXT NOT NULL,
    email_template LONGTEXT,
    icone VARCHAR(50) DEFAULT 'fas fa-bell',
    cor VARCHAR(7) DEFAULT '#667eea',
    ativo BOOLEAN DEFAULT TRUE,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_categoria (categoria),
    INDEX idx_ativo (ativo)
);

-- Tabela de logs de envio de notificações
CREATE TABLE IF NOT EXISTS notificacao_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    notificacao_id INT NOT NULL,
    tipo_envio ENUM('email', 'push', 'in_app') NOT NULL,
    status ENUM('enviado', 'falhou', 'pendente') DEFAULT 'pendente',
    data_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    erro_mensagem TEXT DEFAULT NULL,
    FOREIGN KEY (notificacao_id) REFERENCES notificacoes(id) ON DELETE CASCADE,
    INDEX idx_notificacao_id (notificacao_id),
    INDEX idx_tipo_envio (tipo_envio),
    INDEX idx_status (status),
    INDEX idx_data_envio (data_envio)
);

-- Inserir templates de notificação padrão
INSERT INTO notificacao_templates (nome, categoria, titulo_template, mensagem_template, icone, cor) VALUES
('Curso Concluído', 'curso', 'Parabéns! Curso Concluído', 'Você concluiu o curso "{{curso_titulo}}" com sucesso!', 'fas fa-trophy', '#28a745'),
('Nova Aula', 'aula', 'Nova Aula Disponível', 'Uma nova aula foi adicionada ao curso "{{curso_titulo}}": {{aula_titulo}}', 'fas fa-play', '#17a2b8'),
('Nova Matrícula', 'matricula', 'Matrícula Realizada', 'Sua matrícula no curso "{{curso_titulo}}" foi realizada com sucesso!', 'fas fa-user-plus', '#28a745'),
('Certificado Emitido', 'certificado', 'Certificado Emitido', 'Seu certificado do curso "{{curso_titulo}}" foi emitido e está disponível para download!', 'fas fa-certificate', '#ffc107'),
('Nova Avaliação', 'quiz', 'Nova Avaliação Disponível', 'Uma nova avaliação está disponível no curso "{{curso_titulo}}": {{quiz_titulo}}', 'fas fa-question-circle', '#ffc107'),
('Lembrete de Estudo', 'lembrete', 'Lembrete de Estudo', 'Você tem cursos em andamento. Que tal continuar seus estudos?', 'fas fa-book', '#6c757d'),
('Sistema', 'sistema', 'Notificação do Sistema', '{{mensagem}}', 'fas fa-bell', '#667eea');

-- Inserir configurações padrão para usuários existentes
INSERT INTO notificacao_configuracoes (usuario_id, categoria, email_ativo, push_ativo, in_app_ativo)
SELECT 
    u.id,
    'curso',
    TRUE,
    TRUE,
    TRUE
FROM usuarios u
WHERE u.tipo = 'aluno'
ON DUPLICATE KEY UPDATE email_ativo = TRUE;

INSERT INTO notificacao_configuracoes (usuario_id, categoria, email_ativo, push_ativo, in_app_ativo)
SELECT 
    u.id,
    'aula',
    TRUE,
    TRUE,
    TRUE
FROM usuarios u
WHERE u.tipo = 'aluno'
ON DUPLICATE KEY UPDATE email_ativo = TRUE;

INSERT INTO notificacao_configuracoes (usuario_id, categoria, email_ativo, push_ativo, in_app_ativo)
SELECT 
    u.id,
    'matricula',
    TRUE,
    TRUE,
    TRUE
FROM usuarios u
WHERE u.tipo = 'aluno'
ON DUPLICATE KEY UPDATE email_ativo = TRUE;

INSERT INTO notificacao_configuracoes (usuario_id, categoria, email_ativo, push_ativo, in_app_ativo)
SELECT 
    u.id,
    'certificado',
    TRUE,
    TRUE,
    TRUE
FROM usuarios u
WHERE u.tipo = 'aluno'
ON DUPLICATE KEY UPDATE email_ativo = TRUE;

INSERT INTO notificacao_configuracoes (usuario_id, categoria, email_ativo, push_ativo, in_app_ativo)
SELECT 
    u.id,
    'quiz',
    TRUE,
    TRUE,
    TRUE
FROM usuarios u
WHERE u.tipo = 'aluno'
ON DUPLICATE KEY UPDATE email_ativo = TRUE;

INSERT INTO notificacao_configuracoes (usuario_id, categoria, email_ativo, push_ativo, in_app_ativo)
SELECT 
    u.id,
    'lembrete',
    FALSE,
    TRUE,
    TRUE
FROM usuarios u
WHERE u.tipo = 'aluno'
ON DUPLICATE KEY UPDATE email_ativo = FALSE;

INSERT INTO notificacao_configuracoes (usuario_id, categoria, email_ativo, push_ativo, in_app_ativo)
SELECT 
    u.id,
    'sistema',
    TRUE,
    TRUE,
    TRUE
FROM usuarios u
WHERE u.tipo = 'aluno'
ON DUPLICATE KEY UPDATE email_ativo = TRUE;

-- Inserir notificações de exemplo
INSERT INTO notificacoes (usuario_id, titulo, mensagem, tipo, categoria, prioridade, icone, cor) VALUES
(2, 'Bem-vindo à Plataforma EAD!', 'Seja bem-vindo à nossa plataforma de ensino a distância. Explore os cursos disponíveis e comece sua jornada de aprendizado.', 'success', 'sistema', 'alta', 'fas fa-graduation-cap', '#28a745'),
(2, 'Curso PHP Básico Disponível', 'O curso "PHP para Iniciantes" está disponível para matrícula. Aproveite esta oportunidade!', 'info', 'curso', 'normal', 'fas fa-book', '#17a2b8'),
(2, 'Lembrete de Estudo', 'Você tem cursos em andamento. Que tal continuar seus estudos hoje?', 'info', 'lembrete', 'baixa', 'fas fa-book', '#6c757d');

-- Adicionar índices para melhor performance
CREATE INDEX IF NOT EXISTS idx_notificacoes_usuario_status_ativo ON notificacoes(usuario_id, status, ativo);
CREATE INDEX IF NOT EXISTS idx_notificacoes_categoria_prioridade ON notificacoes(categoria, prioridade);
CREATE INDEX IF NOT EXISTS idx_notificacoes_data_criacao_desc ON notificacoes(data_criacao DESC);

-- Adicionar trigger para limpar notificações antigas automaticamente
DELIMITER //
CREATE EVENT IF NOT EXISTS cleanup_old_notifications
ON SCHEDULE EVERY 1 DAY
STARTS CURRENT_TIMESTAMP
DO
BEGIN
    -- Arquivar notificações lidas com mais de 30 dias
    UPDATE notificacoes 
    SET status = 'arquivada' 
    WHERE status = 'lida' 
    AND data_leitura < DATE_SUB(NOW(), INTERVAL 30 DAY);
    
    -- Excluir notificações arquivadas com mais de 90 dias
    UPDATE notificacoes 
    SET ativo = FALSE 
    WHERE status = 'arquivada' 
    AND data_leitura < DATE_SUB(NOW(), INTERVAL 90 DAY);
END//
DELIMITER ;

-- Ativar o event scheduler (requer privilégios SUPER)
-- SET GLOBAL event_scheduler = ON;
