-- Migração: Melhorar tabela de aulas com funcionalidades avançadas
-- Data: $(date)

-- Adicionar colunas à tabela aulas para suportar upload de vídeos e materiais
ALTER TABLE aulas 
ADD COLUMN video_arquivo VARCHAR(500) DEFAULT NULL,
ADD COLUMN video_duracao INT DEFAULT NULL COMMENT 'Duração em segundos',
ADD COLUMN material_arquivo VARCHAR(500) DEFAULT NULL,
ADD COLUMN material_tipo VARCHAR(50) DEFAULT NULL COMMENT 'PDF, DOC, PPT, etc',
ADD COLUMN material_tamanho INT DEFAULT NULL COMMENT 'Tamanho em bytes',
ADD COLUMN status ENUM('rascunho', 'publicado', 'arquivado') DEFAULT 'rascunho',
ADD COLUMN data_publicacao TIMESTAMP NULL,
ADD COLUMN data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
ADD COLUMN visualizacoes INT DEFAULT 0,
ADD COLUMN tipo_aula ENUM('video', 'texto', 'material', 'quiz', 'atividade') DEFAULT 'video';

-- Criar tabela de materiais de aula (para múltiplos materiais por aula)
CREATE TABLE IF NOT EXISTS aula_materiais (
    id INT AUTO_INCREMENT PRIMARY KEY,
    aula_id INT NOT NULL,
    nome_arquivo VARCHAR(255) NOT NULL,
    nome_original VARCHAR(255) NOT NULL,
    caminho_arquivo VARCHAR(500) NOT NULL,
    tipo_arquivo VARCHAR(50) NOT NULL,
    tamanho_arquivo INT NOT NULL,
    ativo BOOLEAN DEFAULT TRUE,
    data_upload TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (aula_id) REFERENCES aulas(id) ON DELETE CASCADE
);

-- Criar tabela de progresso detalhado das aulas
CREATE TABLE IF NOT EXISTS aula_progresso (
    id INT AUTO_INCREMENT PRIMARY KEY,
    aluno_id INT NOT NULL,
    aula_id INT NOT NULL,
    status ENUM('nao_iniciada', 'em_andamento', 'concluida') DEFAULT 'nao_iniciada',
    progresso_percentual DECIMAL(5,2) DEFAULT 0.00,
    tempo_assistido INT DEFAULT 0 COMMENT 'Tempo em segundos',
    data_inicio TIMESTAMP NULL,
    data_conclusao TIMESTAMP NULL,
    data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (aluno_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (aula_id) REFERENCES aulas(id) ON DELETE CASCADE,
    UNIQUE KEY unique_aula_progresso (aluno_id, aula_id)
);

-- Criar índices para melhor performance
CREATE INDEX idx_aulas_curso_ordem ON aulas(curso_id, ordem);
CREATE INDEX idx_aulas_status ON aulas(status);
CREATE INDEX idx_aulas_tipo ON aulas(tipo_aula);
CREATE INDEX idx_aula_materiais_aula ON aula_materiais(aula_id);
CREATE INDEX idx_aula_progresso_aluno ON aula_progresso(aluno_id);
CREATE INDEX idx_aula_progresso_aula ON aula_progresso(aula_id);

-- Atualizar aulas existentes para ter status publicado
UPDATE aulas SET status = 'publicado', data_publicacao = data_criacao WHERE status IS NULL;
