-- Sistema de Business Intelligence (BI) para Plataforma EAD
-- Adiciona views e procedures para relatórios avançados

USE u795522601_portalead;

-- View para métricas gerais do sistema
CREATE OR REPLACE VIEW v_bi_metrics AS
SELECT 
    (SELECT COUNT(*) FROM usuarios WHERE tipo = 'aluno' AND ativo = 1) as total_alunos_ativos,
    (SELECT COUNT(*) FROM usuarios WHERE tipo = 'admin' AND ativo = 1) as total_admins,
    (SELECT COUNT(*) FROM cursos WHERE ativo = 1) as total_cursos_ativos,
    (SELECT COUNT(*) FROM turmas WHERE ativo = 1) as total_turmas_ativas,
    (SELECT COUNT(*) FROM matriculas WHERE status = 'ativa') as total_matriculas_ativas,
    (SELECT COUNT(*) FROM matriculas WHERE status = 'concluida') as total_conclusoes,
    (SELECT SUM(preco) FROM cursos WHERE ativo = 1) as receita_potencial,
    (SELECT AVG(preco) FROM cursos WHERE ativo = 1) as preco_medio_curso;

-- View para análise de matrículas por período
CREATE OR REPLACE VIEW v_bi_enrollments_analysis AS
SELECT 
    DATE_FORMAT(data_matricula, '%Y-%m') as periodo,
    COUNT(*) as total_matriculas,
    COUNT(CASE WHEN status = 'ativa' THEN 1 END) as matriculas_ativas,
    COUNT(CASE WHEN status = 'concluida' THEN 1 END) as matriculas_concluidas,
    COUNT(CASE WHEN status = 'cancelada' THEN 1 END) as matriculas_canceladas,
    ROUND((COUNT(CASE WHEN status = 'concluida' THEN 1 END) / COUNT(*)) * 100, 2) as taxa_conclusao
FROM matriculas 
WHERE data_matricula >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
GROUP BY DATE_FORMAT(data_matricula, '%Y-%m')
ORDER BY periodo DESC;

-- View para análise de cursos
CREATE OR REPLACE VIEW v_bi_courses_analysis AS
SELECT 
    c.id,
    c.titulo,
    c.preco,
    c.carga_horaria,
    c.data_criacao,
    COUNT(DISTINCT t.id) as total_turmas,
    COUNT(DISTINCT m.id) as total_matriculas,
    COUNT(DISTINCT CASE WHEN m.status = 'concluida' THEN m.id END) as conclusoes,
    COUNT(DISTINCT a.id) as total_aulas,
    ROUND((COUNT(DISTINCT CASE WHEN m.status = 'concluida' THEN m.id END) / COUNT(DISTINCT m.id)) * 100, 2) as taxa_conclusao_curso,
    (c.preco * COUNT(DISTINCT m.id)) as receita_gerada
FROM cursos c
LEFT JOIN turmas t ON c.id = t.curso_id AND t.ativo = 1
LEFT JOIN matriculas m ON t.id = m.turma_id
LEFT JOIN aulas a ON c.id = a.curso_id AND a.ativo = 1
WHERE c.ativo = 1
GROUP BY c.id, c.titulo, c.preco, c.carga_horaria, c.data_criacao
ORDER BY total_matriculas DESC;

-- View para análise de progresso dos alunos
CREATE OR REPLACE VIEW v_bi_student_progress AS
SELECT 
    u.id as aluno_id,
    u.nome as aluno_nome,
    u.email,
    c.id as curso_id,
    c.titulo as curso_titulo,
    COUNT(DISTINCT a.id) as total_aulas_curso,
    COUNT(DISTINCT pa.aula_id) as aulas_concluidas,
    ROUND((COUNT(DISTINCT pa.aula_id) / COUNT(DISTINCT a.id)) * 100, 2) as percentual_conclusao,
    CASE 
        WHEN COUNT(DISTINCT pa.aula_id) = COUNT(DISTINCT a.id) THEN 'Concluído'
        WHEN COUNT(DISTINCT pa.aula_id) = 0 THEN 'Não iniciado'
        ELSE 'Em andamento'
    END as status_progresso,
    MAX(pa.data_conclusao) as ultima_atividade
FROM usuarios u
JOIN matriculas m ON u.id = m.aluno_id
JOIN turmas t ON m.turma_id = t.id
JOIN cursos c ON t.curso_id = c.id
LEFT JOIN aulas a ON c.id = a.curso_id AND a.ativo = 1
LEFT JOIN progresso_aulas pa ON a.id = pa.aula_id AND pa.aluno_id = u.id AND pa.concluida = 1
WHERE u.tipo = 'aluno' AND u.ativo = 1 AND m.status = 'ativa'
GROUP BY u.id, u.nome, u.email, c.id, c.titulo;

-- View para análise de engajamento
CREATE OR REPLACE VIEW v_bi_engagement_analysis AS
SELECT 
    DATE_FORMAT(pa.data_conclusao, '%Y-%m') as periodo,
    COUNT(DISTINCT pa.aluno_id) as alunos_ativos,
    COUNT(pa.id) as aulas_concluidas,
    ROUND(COUNT(pa.id) / COUNT(DISTINCT pa.aluno_id), 2) as media_aulas_por_aluno,
    COUNT(DISTINCT a.curso_id) as cursos_com_atividade
FROM progresso_aulas pa
JOIN aulas a ON pa.aula_id = a.id
WHERE pa.data_conclusao >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
GROUP BY DATE_FORMAT(pa.data_conclusao, '%Y-%m')
ORDER BY periodo DESC;

-- View para análise de receita
CREATE OR REPLACE VIEW v_bi_revenue_analysis AS
SELECT 
    DATE_FORMAT(m.data_matricula, '%Y-%m') as periodo,
    COUNT(m.id) as total_matriculas,
    SUM(c.preco) as receita_total,
    AVG(c.preco) as ticket_medio,
    COUNT(DISTINCT c.id) as cursos_vendidos
FROM matriculas m
JOIN turmas t ON m.turma_id = t.id
JOIN cursos c ON t.curso_id = c.id
WHERE m.data_matricula >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
GROUP BY DATE_FORMAT(m.data_matricula, '%Y-%m')
ORDER BY periodo DESC;

-- View para análise de retenção de alunos
CREATE OR REPLACE VIEW v_bi_retention_analysis AS
SELECT 
    u.id as aluno_id,
    u.nome,
    u.data_criacao as data_cadastro,
    COUNT(DISTINCT m.turma_id) as total_turmas,
    COUNT(DISTINCT CASE WHEN m.status = 'concluida' THEN m.turma_id END) as turmas_concluidas,
    COUNT(DISTINCT pa.aula_id) as aulas_concluidas_total,
    MAX(pa.data_conclusao) as ultima_atividade,
    DATEDIFF(NOW(), MAX(pa.data_conclusao)) as dias_sem_atividade,
    CASE 
        WHEN DATEDIFF(NOW(), MAX(pa.data_conclusao)) <= 7 THEN 'Ativo'
        WHEN DATEDIFF(NOW(), MAX(pa.data_conclusao)) <= 30 THEN 'Inativo'
        ELSE 'Abandonado'
    END as status_engajamento
FROM usuarios u
LEFT JOIN matriculas m ON u.id = m.aluno_id
LEFT JOIN progresso_aulas pa ON u.id = pa.aluno_id
WHERE u.tipo = 'aluno' AND u.ativo = 1
GROUP BY u.id, u.nome, u.data_criacao;

-- Procedure para relatório de performance geral
DELIMITER //
CREATE PROCEDURE sp_bi_performance_report(IN start_date DATE, IN end_date DATE)
BEGIN
    SELECT 
        'Métricas Gerais' as categoria,
        'Total de Alunos' as metrica,
        COUNT(*) as valor
    FROM usuarios 
    WHERE tipo = 'aluno' AND ativo = 1
    AND data_criacao BETWEEN start_date AND end_date
    
    UNION ALL
    
    SELECT 
        'Métricas Gerais' as categoria,
        'Total de Cursos' as metrica,
        COUNT(*) as valor
    FROM cursos 
    WHERE ativo = 1
    AND data_criacao BETWEEN start_date AND end_date
    
    UNION ALL
    
    SELECT 
        'Métricas Gerais' as categoria,
        'Total de Matrículas' as metrica,
        COUNT(*) as valor
    FROM matriculas 
    WHERE data_matricula BETWEEN start_date AND end_date
    
    UNION ALL
    
    SELECT 
        'Métricas Gerais' as categoria,
        'Taxa de Conclusão (%)' as metrica,
        ROUND((COUNT(CASE WHEN status = 'concluida' THEN 1 END) / COUNT(*)) * 100, 2) as valor
    FROM matriculas 
    WHERE data_matricula BETWEEN start_date AND end_date;
END //
DELIMITER ;

-- Procedure para relatório de cursos mais populares
DELIMITER //
CREATE PROCEDURE sp_bi_popular_courses(IN limit_count INT)
BEGIN
    SELECT 
        c.titulo,
        c.preco,
        COUNT(m.id) as total_matriculas,
        COUNT(CASE WHEN m.status = 'concluida' THEN 1 END) as conclusoes,
        ROUND((COUNT(CASE WHEN m.status = 'concluida' THEN 1 END) / COUNT(m.id)) * 100, 2) as taxa_conclusao,
        (c.preco * COUNT(m.id)) as receita_gerada
    FROM cursos c
    LEFT JOIN turmas t ON c.id = t.curso_id
    LEFT JOIN matriculas m ON t.id = m.turma_id
    WHERE c.ativo = 1
    GROUP BY c.id, c.titulo, c.preco
    ORDER BY total_matriculas DESC
    LIMIT limit_count;
END //
DELIMITER ;

-- Procedure para relatório de alunos com baixo engajamento
DELIMITER //
CREATE PROCEDURE sp_bi_low_engagement_students(IN days_threshold INT)
BEGIN
    SELECT 
        u.nome,
        u.email,
        u.data_criacao,
        COUNT(DISTINCT m.turma_id) as turmas_matriculadas,
        COUNT(DISTINCT pa.aula_id) as aulas_concluidas,
        MAX(pa.data_conclusao) as ultima_atividade,
        CASE 
            WHEN MAX(pa.data_conclusao) IS NULL THEN 999
            ELSE DATEDIFF(NOW(), MAX(pa.data_conclusao))
        END as dias_sem_atividade
    FROM usuarios u
    LEFT JOIN matriculas m ON u.id = m.aluno_id
    LEFT JOIN progresso_aulas pa ON u.id = pa.aluno_id
    WHERE u.tipo = 'aluno' 
    AND u.ativo = 1
    GROUP BY u.id, u.nome, u.email, u.data_criacao
    HAVING COUNT(DISTINCT m.turma_id) > 0
    ORDER BY dias_sem_atividade DESC;
END //
DELIMITER ;

-- Índices para otimizar consultas de BI
CREATE INDEX IF NOT EXISTS idx_matriculas_data_status ON matriculas(data_matricula, status);
CREATE INDEX IF NOT EXISTS idx_progresso_data_conclusao ON progresso_aulas(data_conclusao);
CREATE INDEX IF NOT EXISTS idx_usuarios_tipo_ativo ON usuarios(tipo, ativo);
CREATE INDEX IF NOT EXISTS idx_cursos_ativo ON cursos(ativo);
CREATE INDEX IF NOT EXISTS idx_turmas_ativo ON turmas(ativo);

-- Tabela para agendamento de relatórios
CREATE TABLE IF NOT EXISTS report_schedules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    report_type ENUM('enrollments', 'students', 'courses', 'progress', 'revenue') NOT NULL,
    frequency ENUM('daily', 'weekly', 'monthly') NOT NULL,
    time TIME NOT NULL,
    email VARCHAR(255) NOT NULL,
    filters JSON,
    active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabela para logs de execução de relatórios
CREATE TABLE IF NOT EXISTS report_execution_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    schedule_id INT NOT NULL,
    executed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('success', 'error') NOT NULL,
    message TEXT,
    file_path VARCHAR(500),
    FOREIGN KEY (schedule_id) REFERENCES report_schedules(id) ON DELETE CASCADE
);

-- Inserir dados de exemplo para testes (apenas se não existirem)
INSERT IGNORE INTO progresso_aulas (aluno_id, aula_id, concluida, data_conclusao) VALUES 
(2, 1, 1, NOW() - INTERVAL 5 DAY),
(2, 2, 1, NOW() - INTERVAL 3 DAY),
(2, 3, 0, NULL),
(2, 4, 1, NOW() - INTERVAL 1 DAY);
