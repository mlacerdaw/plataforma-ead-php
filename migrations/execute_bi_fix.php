<?php
// Script para corrigir o erro "Invalid use of group function" no BI Dashboard
require_once __DIR__ . '/../config/database.php';

try {
    $database = new Database();
    $db = $database->getConnection();
    
    echo "Iniciando correção do BI Dashboard...\n";
    
    // 1. Dropar procedures existentes que podem ter problemas
    $procedures_to_drop = [
        'sp_bi_performance_report',
        'sp_bi_popular_courses', 
        'sp_bi_low_engagement_students'
    ];
    
    foreach ($procedures_to_drop as $procedure) {
        try {
            $db->exec("DROP PROCEDURE IF EXISTS $procedure");
            echo "✓ Procedure $procedure removida\n";
        } catch (Exception $e) {
            echo "⚠ Erro ao remover $procedure: " . $e->getMessage() . "\n";
        }
    }
    
    // 2. Recriar sp_bi_performance_report corrigida
    $sql_performance = "CREATE PROCEDURE sp_bi_performance_report(IN start_date DATE, IN end_date DATE)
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
    END";
    
    $db->exec($sql_performance);
    echo "✓ Procedure sp_bi_performance_report criada\n";
    
    // 3. Recriar sp_bi_popular_courses
    $sql_popular = "CREATE PROCEDURE sp_bi_popular_courses(IN limit_count INT)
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
    END";
    
    $db->exec($sql_popular);
    echo "✓ Procedure sp_bi_popular_courses criada\n";
    
    // 4. Recriar sp_bi_low_engagement_students corrigida
    $sql_low_engagement = "CREATE PROCEDURE sp_bi_low_engagement_students(IN days_threshold INT)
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
    END";
    
    $db->exec($sql_low_engagement);
    echo "✓ Procedure sp_bi_low_engagement_students criada\n";
    
    // 5. Verificar se as procedures foram criadas
    $stmt = $db->query("SHOW PROCEDURE STATUS WHERE Name LIKE 'sp_bi_%'");
    $procedures = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "\nProcedures criadas:\n";
    foreach ($procedures as $proc) {
        echo "- " . $proc['Name'] . " (" . $proc['Status'] . ")\n";
    }
    
    echo "\n✅ Correção do BI Dashboard concluída com sucesso!\n";
    echo "Agora você pode acessar o dashboard sem erros.\n";
    
} catch (Exception $e) {
    echo "❌ Erro durante a correção: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}
?>