-- Plataforma EAD - Estrutura do Banco de Dados
-- MySQL/MariaDB
-- Banco: u795522601_portalead

-- Usar o banco correto
USE u795522601_portalead;

-- Tabela de usuários
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL,
    tipo ENUM('admin', 'aluno') NOT NULL DEFAULT 'aluno',
    ativo BOOLEAN DEFAULT TRUE,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabela de cursos
CREATE TABLE IF NOT EXISTS cursos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    descricao TEXT,
    carga_horaria INT DEFAULT 0,
    preco DECIMAL(10,2) DEFAULT 0.00,
    ativo BOOLEAN DEFAULT TRUE,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabela de turmas
CREATE TABLE IF NOT EXISTS turmas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    curso_id INT NOT NULL,
    nome VARCHAR(100) NOT NULL,
    data_inicio DATE,
    data_fim DATE,
    max_alunos INT DEFAULT 50,
    ativo BOOLEAN DEFAULT TRUE,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (curso_id) REFERENCES cursos(id) ON DELETE CASCADE
);

-- Tabela de matrículas (relacionamento entre alunos e turmas)
CREATE TABLE IF NOT EXISTS matriculas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    aluno_id INT NOT NULL,
    turma_id INT NOT NULL,
    status ENUM('ativa', 'concluida', 'cancelada') DEFAULT 'ativa',
    data_matricula TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_conclusao TIMESTAMP NULL,
    FOREIGN KEY (aluno_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (turma_id) REFERENCES turmas(id) ON DELETE CASCADE,
    UNIQUE KEY unique_matricula (aluno_id, turma_id)
);

-- Tabela de aulas/conteúdo
CREATE TABLE IF NOT EXISTS aulas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    curso_id INT NOT NULL,
    titulo VARCHAR(200) NOT NULL,
    descricao TEXT,
    ordem INT DEFAULT 0,
    conteudo TEXT,
    video_url VARCHAR(500),
    ativo BOOLEAN DEFAULT TRUE,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (curso_id) REFERENCES cursos(id) ON DELETE CASCADE
);

-- Tabela de progresso do aluno
CREATE TABLE IF NOT EXISTS progresso_aulas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    aluno_id INT NOT NULL,
    aula_id INT NOT NULL,
    concluida BOOLEAN DEFAULT FALSE,
    data_conclusao TIMESTAMP NULL,
    FOREIGN KEY (aluno_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (aula_id) REFERENCES aulas(id) ON DELETE CASCADE,
    UNIQUE KEY unique_progresso (aluno_id, aula_id)
);

-- Inserir usuário administrador padrão (se não existir)
INSERT IGNORE INTO usuarios (nome, email, senha, tipo) VALUES 
('Administrador', 'admin@plataforma.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Inserir usuário demo (aluno) (se não existir)
INSERT IGNORE INTO usuarios (nome, email, senha, tipo) VALUES 
('Aluno Demo', 'aluno@demo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'aluno');

-- Inserir cursos de exemplo (se não existirem)
INSERT IGNORE INTO cursos (id, titulo, descricao, carga_horaria, preco) VALUES 
(1, 'PHP para Iniciantes', 'Aprenda PHP do zero com exemplos práticos', 40, 199.90),
(2, 'Desenvolvimento Web Completo', 'HTML, CSS, JavaScript e PHP', 80, 399.90);

-- Inserir turmas de exemplo (se não existirem)
INSERT IGNORE INTO turmas (id, curso_id, nome, data_inicio, data_fim, max_alunos) VALUES 
(1, 1, 'Turma PHP 2024-01', '2024-01-15', '2024-03-15', 30),
(2, 2, 'Turma Web 2024-01', '2024-02-01', '2024-05-01', 25);

-- Inserir aulas de exemplo (se não existirem)
INSERT IGNORE INTO aulas (id, curso_id, titulo, descricao, ordem, conteudo) VALUES 
(1, 1, 'Introdução ao PHP', 'Conceitos básicos e configuração do ambiente', 1, 'Nesta aula você aprenderá os conceitos fundamentais do PHP...'),
(2, 1, 'Variáveis e Tipos de Dados', 'Como declarar e usar variáveis em PHP', 2, 'PHP é uma linguagem de tipagem dinâmica...'),
(3, 2, 'HTML Básico', 'Estrutura e elementos fundamentais do HTML', 1, 'HTML é a base de toda página web...'),
(4, 2, 'CSS para Estilização', 'Como estilizar páginas com CSS', 2, 'CSS permite controlar a aparência visual...');
