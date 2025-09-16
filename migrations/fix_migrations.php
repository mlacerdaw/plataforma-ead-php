<?php
/**
 * Script para corrigir e executar migrações problemáticas
 */

require_once __DIR__ . '/../config/database.php';

$database = new Database();
$conn = $database->getConnection();

if (!$conn) {
    die("Erro de conexão com o banco de dados");
}

echo "🔧 Corrigindo e executando migrações...\n\n";

// 1. Corrigir índices duplicados
echo "🔄 Corrigindo índices duplicados...\n";

$fix_indexes = [
    "DROP INDEX IF EXISTS idx_cursos_nivel ON cursos",
    "DROP INDEX IF EXISTS idx_aulas_status ON aulas",
    "CREATE INDEX IF NOT EXISTS idx_cursos_nivel ON cursos(nivel)",
    "CREATE INDEX IF NOT EXISTS idx_aulas_status ON aulas(status)"
];

foreach ($fix_indexes as $sql) {
    try {
        $conn->exec($sql);
        echo "✅ $sql\n";
    } catch (Exception $e) {
        echo "⚠️  $sql - " . $e->getMessage() . "\n";
    }
}

// 2. Criar tabelas de BI (sem procedures problemáticas)
echo "\n🔄 Criando tabelas de BI...\n";

$bi_tables = [
    "CREATE TABLE IF NOT EXISTS report_schedules (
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
    )",
    
    "CREATE TABLE IF NOT EXISTS report_execution_logs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        schedule_id INT NOT NULL,
        executed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        status ENUM('success', 'error') NOT NULL,
        message TEXT,
        file_path VARCHAR(500),
        FOREIGN KEY (schedule_id) REFERENCES report_schedules(id) ON DELETE CASCADE
    )"
];

foreach ($bi_tables as $sql) {
    try {
        $conn->exec($sql);
        echo "✅ Tabela de BI criada\n";
    } catch (Exception $e) {
        echo "❌ Erro: " . $e->getMessage() . "\n";
    }
}

// 3. Criar views de BI (sem procedures)
echo "\n🔄 Criando views de BI...\n";

$bi_views = [
    "CREATE OR REPLACE VIEW v_bi_metrics AS
    SELECT 
        (SELECT COUNT(*) FROM usuarios WHERE tipo = 'aluno' AND ativo = 1) as total_alunos_ativos,
        (SELECT COUNT(*) FROM usuarios WHERE tipo = 'admin' AND ativo = 1) as total_admins,
        (SELECT COUNT(*) FROM cursos WHERE ativo = 1) as total_cursos_ativos,
        (SELECT COUNT(*) FROM turmas WHERE ativo = 1) as total_turmas_ativas,
        (SELECT COUNT(*) FROM matriculas WHERE status = 'ativa') as total_matriculas_ativas,
        (SELECT COUNT(*) FROM matriculas WHERE status = 'concluida') as total_conclusoes,
        (SELECT SUM(preco) FROM cursos WHERE ativo = 1) as receita_potencial,
        (SELECT AVG(preco) FROM cursos WHERE ativo = 1) as preco_medio_curso",
    
    "CREATE OR REPLACE VIEW v_bi_enrollments_analysis AS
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
    ORDER BY periodo DESC"
];

foreach ($bi_views as $sql) {
    try {
        $conn->exec($sql);
        echo "✅ View de BI criada\n";
    } catch (Exception $e) {
        echo "❌ Erro: " . $e->getMessage() . "\n";
    }
}

// 4. Adicionar campos de curso que faltam
echo "\n🔄 Adicionando campos de curso...\n";

$course_fields = [
    "ALTER TABLE cursos ADD COLUMN IF NOT EXISTS nivel ENUM('iniciante', 'intermediario', 'avancado') DEFAULT 'iniciante'",
    "ALTER TABLE cursos ADD COLUMN IF NOT EXISTS categoria VARCHAR(100) DEFAULT 'Geral'",
    "ALTER TABLE cursos ADD COLUMN IF NOT EXISTS tags TEXT",
    "ALTER TABLE cursos ADD COLUMN IF NOT EXISTS preco DECIMAL(10,2) DEFAULT 0.00",
    "ALTER TABLE cursos ADD COLUMN IF NOT EXISTS carga_horaria INT DEFAULT 0",
    "ALTER TABLE cursos ADD COLUMN IF NOT EXISTS imagem_url VARCHAR(500)",
    "ALTER TABLE cursos ADD COLUMN IF NOT EXISTS visualizacoes INT DEFAULT 0",
    "ALTER TABLE cursos ADD COLUMN IF NOT EXISTS data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP"
];

foreach ($course_fields as $sql) {
    try {
        $conn->exec($sql);
        echo "✅ Campo adicionado\n";
    } catch (Exception $e) {
        echo "⚠️  Campo já existe ou erro: " . $e->getMessage() . "\n";
    }
}

// 5. Adicionar campos de aula que faltam
echo "\n🔄 Adicionando campos de aula...\n";

$lesson_fields = [
    "ALTER TABLE aulas ADD COLUMN IF NOT EXISTS status ENUM('rascunho', 'publicada', 'arquivada') DEFAULT 'rascunho'",
    "ALTER TABLE aulas ADD COLUMN IF NOT EXISTS ordem INT DEFAULT 0",
    "ALTER TABLE aulas ADD COLUMN IF NOT EXISTS duracao_minutos INT DEFAULT 0",
    "ALTER TABLE aulas ADD COLUMN IF NOT EXISTS material_apoio TEXT",
    "ALTER TABLE aulas ADD COLUMN IF NOT EXISTS data_publicacao TIMESTAMP NULL",
    "ALTER TABLE aulas ADD COLUMN IF NOT EXISTS visualizacoes INT DEFAULT 0"
];

foreach ($lesson_fields as $sql) {
    try {
        $conn->exec($sql);
        echo "✅ Campo adicionado\n";
    } catch (Exception $e) {
        echo "⚠️  Campo já existe ou erro: " . $e->getMessage() . "\n";
    }
}

// 6. Inserir dados de exemplo (apenas se não existirem)
echo "\n🔄 Inserindo dados de exemplo...\n";

$sample_data = [
    "INSERT IGNORE INTO cursos (titulo, descricao, nivel, categoria, preco, carga_horaria) VALUES 
    ('PHP para Iniciantes', 'Aprenda PHP do zero', 'iniciante', 'Programação', 199.90, 40),
    ('JavaScript Avançado', 'JavaScript moderno e frameworks', 'avancado', 'Programação', 299.90, 60)",
    
    "INSERT IGNORE INTO aulas (curso_id, titulo, descricao, status, ordem, duracao_minutos) VALUES 
    (1, 'Introdução ao PHP', 'Primeiros passos com PHP', 'publicada', 1, 30),
    (1, 'Variáveis e Tipos', 'Trabalhando com variáveis', 'publicada', 2, 45),
    (2, 'ES6+ Features', 'Recursos modernos do JavaScript', 'publicada', 1, 60)"
];

foreach ($sample_data as $sql) {
    try {
        $conn->exec($sql);
        echo "✅ Dados de exemplo inseridos\n";
    } catch (Exception $e) {
        echo "⚠️  Dados já existem ou erro: " . $e->getMessage() . "\n";
    }
}

echo "\n🎉 Migrações corrigidas e executadas com sucesso!\n";
echo "✅ Índices duplicados corrigidos\n";
echo "✅ Tabelas de BI criadas\n";
echo "✅ Views de BI criadas\n";
echo "✅ Campos de curso adicionados\n";
echo "✅ Campos de aula adicionados\n";
echo "✅ Dados de exemplo inseridos\n";
?>
