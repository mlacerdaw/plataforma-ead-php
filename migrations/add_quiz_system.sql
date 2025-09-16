-- Sistema de Quiz/Avaliações
-- Adiciona tabelas para sistema completo de avaliações

-- Tabela de quizzes
CREATE TABLE IF NOT EXISTS quizzes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    descricao TEXT,
    curso_id INT NOT NULL,
    tipo ENUM('avaliacao', 'exercicio', 'prova', 'simulado') DEFAULT 'avaliacao',
    tempo_limite INT DEFAULT NULL COMMENT 'Tempo limite em minutos',
    tentativas_maximas INT DEFAULT 1,
    nota_minima DECIMAL(5,2) DEFAULT 70.00,
    peso DECIMAL(3,2) DEFAULT 1.00 COMMENT 'Peso da avaliação no curso',
    ordem INT DEFAULT 0,
    ativo BOOLEAN DEFAULT TRUE,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_inicio DATETIME DEFAULT NULL,
    data_fim DATETIME DEFAULT NULL,
    instrucoes TEXT,
    permitir_revisao BOOLEAN DEFAULT TRUE,
    mostrar_respostas BOOLEAN DEFAULT TRUE,
    aleatorizar_questoes BOOLEAN DEFAULT FALSE,
    aleatorizar_alternativas BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (curso_id) REFERENCES cursos(id) ON DELETE CASCADE,
    INDEX idx_curso_id (curso_id),
    INDEX idx_tipo (tipo),
    INDEX idx_ativo (ativo)
);

-- Tabela de questões
CREATE TABLE IF NOT EXISTS quiz_questoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    quiz_id INT NOT NULL,
    pergunta TEXT NOT NULL,
    tipo ENUM('multipla_escolha', 'verdadeiro_falso', 'dissertativa', 'numerica') DEFAULT 'multipla_escolha',
    pontuacao DECIMAL(5,2) DEFAULT 1.00,
    ordem INT DEFAULT 0,
    ativo BOOLEAN DEFAULT TRUE,
    explicacao TEXT COMMENT 'Explicação da resposta correta',
    midia VARCHAR(255) DEFAULT NULL COMMENT 'Arquivo de mídia (imagem, vídeo, etc)',
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE,
    INDEX idx_quiz_id (quiz_id),
    INDEX idx_tipo (tipo),
    INDEX idx_ordem (ordem)
);

-- Tabela de alternativas/respostas
CREATE TABLE IF NOT EXISTS quiz_respostas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    questao_id INT NOT NULL,
    texto TEXT NOT NULL,
    correta BOOLEAN DEFAULT FALSE,
    ordem INT DEFAULT 0,
    ativo BOOLEAN DEFAULT TRUE,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (questao_id) REFERENCES quiz_questoes(id) ON DELETE CASCADE,
    INDEX idx_questao_id (questao_id),
    INDEX idx_correta (correta)
);

-- Tabela de tentativas de quiz
CREATE TABLE IF NOT EXISTS quiz_tentativas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    aluno_id INT NOT NULL,
    quiz_id INT NOT NULL,
    data_inicio TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_fim TIMESTAMP NULL,
    status ENUM('em_andamento', 'concluida', 'abandonada') DEFAULT 'em_andamento',
    nota DECIMAL(5,2) DEFAULT NULL,
    tempo_restante INT DEFAULT NULL COMMENT 'Tempo restante em minutos',
    ip_address VARCHAR(45) DEFAULT NULL,
    user_agent TEXT DEFAULT NULL,
    FOREIGN KEY (aluno_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE,
    INDEX idx_aluno_id (aluno_id),
    INDEX idx_quiz_id (quiz_id),
    INDEX idx_status (status),
    INDEX idx_data_inicio (data_inicio)
);

-- Tabela de respostas das tentativas
CREATE TABLE IF NOT EXISTS quiz_respostas_tentativa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tentativa_id INT NOT NULL,
    questao_id INT NOT NULL,
    resposta TEXT NOT NULL,
    data_resposta TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tentativa_id) REFERENCES quiz_tentativas(id) ON DELETE CASCADE,
    FOREIGN KEY (questao_id) REFERENCES quiz_questoes(id) ON DELETE CASCADE,
    UNIQUE KEY unique_tentativa_questao (tentativa_id, questao_id),
    INDEX idx_tentativa_id (tentativa_id),
    INDEX idx_questao_id (questao_id)
);

-- Tabela de categorias de questões (para banco de questões)
CREATE TABLE IF NOT EXISTS quiz_categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    cor VARCHAR(7) DEFAULT '#667eea',
    icone VARCHAR(50) DEFAULT 'fas fa-folder',
    ativo BOOLEAN DEFAULT TRUE,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_ativo (ativo)
);

-- Tabela de tags de questões
CREATE TABLE IF NOT EXISTS quiz_tags (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(50) NOT NULL,
    cor VARCHAR(7) DEFAULT '#6c757d',
    ativo BOOLEAN DEFAULT TRUE,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_nome (nome),
    INDEX idx_ativo (ativo)
);

-- Tabela de relacionamento questão-categoria
CREATE TABLE IF NOT EXISTS quiz_questao_categorias (
    questao_id INT NOT NULL,
    categoria_id INT NOT NULL,
    PRIMARY KEY (questao_id, categoria_id),
    FOREIGN KEY (questao_id) REFERENCES quiz_questoes(id) ON DELETE CASCADE,
    FOREIGN KEY (categoria_id) REFERENCES quiz_categorias(id) ON DELETE CASCADE
);

-- Tabela de relacionamento questão-tag
CREATE TABLE IF NOT EXISTS quiz_questao_tags (
    questao_id INT NOT NULL,
    tag_id INT NOT NULL,
    PRIMARY KEY (questao_id, tag_id),
    FOREIGN KEY (questao_id) REFERENCES quiz_questoes(id) ON DELETE CASCADE,
    FOREIGN KEY (tag_id) REFERENCES quiz_tags(id) ON DELETE CASCADE
);

-- Inserir dados de exemplo
INSERT INTO quiz_categorias (nome, descricao, cor, icone) VALUES
('Programação', 'Questões sobre programação e desenvolvimento', '#667eea', 'fas fa-code'),
('Banco de Dados', 'Questões sobre bancos de dados e SQL', '#28a745', 'fas fa-database'),
('Web Development', 'Questões sobre desenvolvimento web', '#ffc107', 'fas fa-globe'),
('Algoritmos', 'Questões sobre algoritmos e estruturas de dados', '#dc3545', 'fas fa-project-diagram');

INSERT INTO quiz_tags (nome, cor) VALUES
('PHP', '#777bb4'),
('JavaScript', '#f7df1e'),
('MySQL', '#4479a1'),
('HTML', '#e34f26'),
('CSS', '#1572b6'),
('Bootstrap', '#7952b3'),
('jQuery', '#0769ad'),
('React', '#61dafb');

-- Inserir quiz de exemplo
INSERT INTO quizzes (titulo, descricao, curso_id, tipo, tempo_limite, tentativas_maximas, nota_minima, instrucoes) VALUES
('Avaliação PHP Básico', 'Avaliação sobre conceitos básicos de PHP', 1, 'avaliacao', 30, 2, 70.00, 'Leia cada questão com atenção. Você tem 30 minutos para completar a avaliação.'),
('Exercício de Lógica', 'Exercício prático de lógica de programação', 1, 'exercicio', NULL, 5, 60.00, 'Este é um exercício prático. Você pode tentar quantas vezes quiser.');

-- Inserir questões de exemplo
INSERT INTO quiz_questoes (quiz_id, pergunta, tipo, pontuacao, ordem, explicacao) VALUES
(1, 'Qual é a forma correta de declarar uma variável em PHP?', 'multipla_escolha', 2.00, 1, 'Em PHP, as variáveis começam com o símbolo $ seguido do nome da variável.'),
(1, 'O PHP é uma linguagem de programação do lado servidor.', 'verdadeiro_falso', 1.00, 2, 'PHP é executado no servidor, não no navegador do cliente.'),
(1, 'Explique a diferença entre GET e POST em PHP.', 'dissertativa', 3.00, 3, 'GET envia dados pela URL, POST envia dados no corpo da requisição. GET é visível, POST é mais seguro.'),
(2, 'Qual é o resultado de 5 + 3 * 2?', 'numerica', 1.00, 1, 'A multiplicação tem precedência sobre a adição: 3 * 2 = 6, então 5 + 6 = 11.');

-- Inserir alternativas para as questões de múltipla escolha
INSERT INTO quiz_respostas (questao_id, texto, correta, ordem) VALUES
(1, '$variavel = valor;', TRUE, 1),
(1, 'variavel = valor;', FALSE, 2),
(1, 'var $variavel = valor;', FALSE, 3),
(1, 'variable = valor;', FALSE, 4),
(2, 'Verdadeiro', TRUE, 1),
(2, 'Falso', FALSE, 2);

-- Adicionar coluna de certificado emitido na tabela de matrículas (se não existir)
ALTER TABLE matriculas 
ADD COLUMN IF NOT EXISTS certificado_emitido BOOLEAN DEFAULT FALSE,
ADD COLUMN IF NOT EXISTS data_certificado TIMESTAMP NULL;

-- Adicionar índices para melhor performance
CREATE INDEX IF NOT EXISTS idx_quiz_tentativas_aluno_quiz ON quiz_tentativas(aluno_id, quiz_id);
CREATE INDEX IF NOT EXISTS idx_quiz_tentativas_status ON quiz_tentativas(status);
CREATE INDEX IF NOT EXISTS idx_quiz_questoes_quiz_ordem ON quiz_questoes(quiz_id, ordem);
CREATE INDEX IF NOT EXISTS idx_quiz_respostas_questao ON quiz_respostas(questao_id);
