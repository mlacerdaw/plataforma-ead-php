-- Migração: Adicionar funcionalidades avançadas aos cursos
-- Data: $(date)

-- Adicionar colunas à tabela cursos
ALTER TABLE cursos 
ADD COLUMN imagem VARCHAR(255) DEFAULT NULL,
ADD COLUMN categoria_id INT DEFAULT NULL,
ADD COLUMN tags TEXT DEFAULT NULL,
ADD COLUMN conteudo_completo LONGTEXT DEFAULT NULL,
ADD COLUMN requisitos TEXT DEFAULT NULL,
ADD COLUMN objetivos TEXT DEFAULT NULL,
ADD COLUMN nivel ENUM('iniciante', 'intermediario', 'avancado') DEFAULT 'iniciante',
ADD COLUMN duracao_estimada VARCHAR(50) DEFAULT NULL,
ADD COLUMN certificado BOOLEAN DEFAULT TRUE,
ADD COLUMN visualizacoes INT DEFAULT 0,
ADD COLUMN avaliacao_media DECIMAL(3,2) DEFAULT 0.00,
ADD COLUMN total_avaliacoes INT DEFAULT 0;

-- Criar tabela de categorias
CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    cor VARCHAR(7) DEFAULT '#007bff',
    icone VARCHAR(50) DEFAULT 'fas fa-folder',
    ativo BOOLEAN DEFAULT TRUE,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Criar tabela de tags
CREATE TABLE tags (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(50) NOT NULL UNIQUE,
    cor VARCHAR(7) DEFAULT '#6c757d',
    ativo BOOLEAN DEFAULT TRUE,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Criar tabela de relacionamento curso-tags
CREATE TABLE curso_tags (
    id INT AUTO_INCREMENT PRIMARY KEY,
    curso_id INT NOT NULL,
    tag_id INT NOT NULL,
    FOREIGN KEY (curso_id) REFERENCES cursos(id) ON DELETE CASCADE,
    FOREIGN KEY (tag_id) REFERENCES tags(id) ON DELETE CASCADE,
    UNIQUE KEY unique_curso_tag (curso_id, tag_id)
);

-- Criar tabela de visualizações de cursos
CREATE TABLE curso_visualizacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    curso_id INT NOT NULL,
    usuario_id INT NOT NULL,
    data_visualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (curso_id) REFERENCES cursos(id) ON DELETE CASCADE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

-- Inserir categorias padrão
INSERT INTO categorias (nome, descricao, cor, icone) VALUES 
('Programação', 'Cursos de desenvolvimento de software', '#28a745', 'fas fa-code'),
('Design', 'Cursos de design gráfico e UX/UI', '#dc3545', 'fas fa-paint-brush'),
('Marketing', 'Cursos de marketing digital e vendas', '#ffc107', 'fas fa-bullhorn'),
('Negócios', 'Cursos de empreendedorismo e gestão', '#17a2b8', 'fas fa-briefcase'),
('Tecnologia', 'Cursos de tecnologia e inovação', '#6f42c1', 'fas fa-microchip'),
('Educação', 'Cursos de educação e ensino', '#fd7e14', 'fas fa-graduation-cap');

-- Inserir tags padrão
INSERT INTO tags (nome, cor) VALUES 
('PHP', '#777bb4'),
('JavaScript', '#f7df1e'),
('Python', '#3776ab'),
('React', '#61dafb'),
('Node.js', '#339933'),
('HTML', '#e34f26'),
('CSS', '#1572b6'),
('Bootstrap', '#7952b3'),
('MySQL', '#4479a1'),
('Git', '#f05032'),
('Iniciante', '#28a745'),
('Intermediário', '#ffc107'),
('Avançado', '#dc3545'),
('Gratuito', '#6c757d'),
('Premium', '#ffd700');

-- Adicionar chave estrangeira para categoria
ALTER TABLE cursos 
ADD FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE SET NULL;

-- Criar índices para melhor performance
CREATE INDEX idx_cursos_categoria ON cursos(categoria_id);
CREATE INDEX idx_cursos_nivel ON cursos(nivel);
CREATE INDEX idx_cursos_ativo ON cursos(ativo);
CREATE INDEX idx_curso_visualizacoes_curso ON curso_visualizacoes(curso_id);
CREATE INDEX idx_curso_visualizacoes_usuario ON curso_visualizacoes(usuario_id);
