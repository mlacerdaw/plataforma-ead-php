-- Fix para o erro "Invalid use of group function" na stored procedure sp_bi_low_engagement_students
-- Este script corrige o problema removendo o uso de DATEDIFF com MAX() na cláusula HAVING

USE u795522601_portalead;

-- Dropar a procedure existente
DROP PROCEDURE IF EXISTS sp_bi_low_engagement_students;

-- Recriar a procedure corrigida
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

-- Verificar se a procedure foi criada corretamente
SHOW PROCEDURE STATUS WHERE Name = 'sp_bi_low_engagement_students';