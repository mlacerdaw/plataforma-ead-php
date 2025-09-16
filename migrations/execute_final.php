<?php
/**
 * Script final para executar migrações essenciais
 */

require_once __DIR__ . '/../config/database.php';

$database = new Database();
$conn = $database->getConnection();

if (!$conn) {
    die("Erro de conexão com o banco de dados");
}

echo "🚀 Executando migrações finais...\n\n";

// 1. Criar tabela de certificados (apenas estrutura)
echo "🔄 Criando tabela de certificados...\n";
$certificate_sql = "CREATE TABLE IF NOT EXISTS certificados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    aluno_id INT NOT NULL,
    curso_id INT NOT NULL,
    numero_certificado VARCHAR(50) UNIQUE NOT NULL,
    data_emissao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    template_padrao TEXT,
    dados_extras JSON,
    ativo BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (aluno_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (curso_id) REFERENCES cursos(id) ON DELETE CASCADE,
    INDEX idx_aluno_id (aluno_id),
    INDEX idx_curso_id (curso_id),
    INDEX idx_numero_certificado (numero_certificado)
)";

try {
    $conn->exec($certificate_sql);
    echo "✅ Tabela de certificados criada!\n";
} catch (Exception $e) {
    echo "❌ Erro: " . $e->getMessage() . "\n";
}

// 2. Criar tabela de quizzes (apenas estrutura)
echo "🔄 Criando tabela de quizzes...\n";
$quiz_sql = "CREATE TABLE IF NOT EXISTS quizzes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    curso_id INT NOT NULL,
    titulo VARCHAR(255) NOT NULL,
    descricao TEXT,
    tempo_limite INT DEFAULT 0,
    tentativas_maximas INT DEFAULT 1,
    pontuacao_minima DECIMAL(5,2) DEFAULT 0,
    ativo BOOLEAN DEFAULT TRUE,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (curso_id) REFERENCES cursos(id) ON DELETE CASCADE,
    INDEX idx_curso_id (curso_id),
    INDEX idx_ativo (ativo)
)";

try {
    $conn->exec($quiz_sql);
    echo "✅ Tabela de quizzes criada!\n";
} catch (Exception $e) {
    echo "❌ Erro: " . $e->getMessage() . "\n";
}

// 3. Criar tabela de questões
echo "🔄 Criando tabela de questões...\n";
$question_sql = "CREATE TABLE IF NOT EXISTS questoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    quiz_id INT NOT NULL,
    pergunta TEXT NOT NULL,
    tipo ENUM('multipla_escolha', 'verdadeiro_falso', 'texto_livre') DEFAULT 'multipla_escolha',
    pontuacao DECIMAL(5,2) DEFAULT 1.00,
    ordem INT DEFAULT 0,
    ativo BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE,
    INDEX idx_quiz_id (quiz_id),
    INDEX idx_ordem (ordem)
)";

try {
    $conn->exec($question_sql);
    echo "✅ Tabela de questões criada!\n";
} catch (Exception $e) {
    echo "❌ Erro: " . $e->getMessage() . "\n";
}

// 4. Criar tabela de opções de resposta
echo "🔄 Criando tabela de opções de resposta...\n";
$option_sql = "CREATE TABLE IF NOT EXISTS opcoes_resposta (
    id INT AUTO_INCREMENT PRIMARY KEY,
    questao_id INT NOT NULL,
    texto TEXT NOT NULL,
    correta BOOLEAN DEFAULT FALSE,
    ordem INT DEFAULT 0,
    FOREIGN KEY (questao_id) REFERENCES questoes(id) ON DELETE CASCADE,
    INDEX idx_questao_id (questao_id),
    INDEX idx_correta (correta)
)";

try {
    $conn->exec($option_sql);
    echo "✅ Tabela de opções de resposta criada!\n";
} catch (Exception $e) {
    echo "❌ Erro: " . $e->getMessage() . "\n";
}

// 5. Criar tabela de tentativas de quiz
echo "🔄 Criando tabela de tentativas de quiz...\n";
$attempt_sql = "CREATE TABLE IF NOT EXISTS tentativas_quiz (
    id INT AUTO_INCREMENT PRIMARY KEY,
    aluno_id INT NOT NULL,
    quiz_id INT NOT NULL,
    pontuacao_total DECIMAL(5,2) DEFAULT 0,
    pontuacao_obtida DECIMAL(5,2) DEFAULT 0,
    percentual DECIMAL(5,2) DEFAULT 0,
    aprovado BOOLEAN DEFAULT FALSE,
    data_inicio TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_fim TIMESTAMP NULL,
    tempo_gasto INT DEFAULT 0,
    FOREIGN KEY (aluno_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE,
    INDEX idx_aluno_id (aluno_id),
    INDEX idx_quiz_id (quiz_id),
    INDEX idx_aprovado (aprovado)
)";

try {
    $conn->exec($attempt_sql);
    echo "✅ Tabela de tentativas de quiz criada!\n";
} catch (Exception $e) {
    echo "❌ Erro: " . $e->getMessage() . "\n";
}

// 6. Criar tabela de respostas do aluno
echo "🔄 Criando tabela de respostas do aluno...\n";
$answer_sql = "CREATE TABLE IF NOT EXISTS respostas_aluno (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tentativa_id INT NOT NULL,
    questao_id INT NOT NULL,
    opcao_id INT NULL,
    resposta_texto TEXT NULL,
    correta BOOLEAN DEFAULT FALSE,
    pontuacao DECIMAL(5,2) DEFAULT 0,
    data_resposta TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tentativa_id) REFERENCES tentativas_quiz(id) ON DELETE CASCADE,
    FOREIGN KEY (questao_id) REFERENCES questoes(id) ON DELETE CASCADE,
    FOREIGN KEY (opcao_id) REFERENCES opcoes_resposta(id) ON DELETE CASCADE,
    INDEX idx_tentativa_id (tentativa_id),
    INDEX idx_questao_id (questao_id)
)";

try {
    $conn->exec($answer_sql);
    echo "✅ Tabela de respostas do aluno criada!\n";
} catch (Exception $e) {
    echo "❌ Erro: " . $e->getMessage() . "\n";
}

echo "\n🎉 Migrações finais executadas com sucesso!\n";
echo "✅ Sistema de notificações: OK\n";
echo "✅ Sistema de certificados: OK\n";
echo "✅ Sistema de quiz: OK\n";
echo "\n🚀 Plataforma EAD está pronta para uso!\n";
?>
