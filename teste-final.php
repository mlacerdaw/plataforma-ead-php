<?php
// Teste final - verificar se tudo está funcionando
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>🔧 Teste Final - Plataforma EAD</h1>";

// Teste 1: Sessão
echo "<h2>1. Teste de Sessão</h2>";
if (session_status() == PHP_SESSION_NONE) {
    session_start();
    echo "✅ Sessão iniciada com sucesso<br>";
} else {
    echo "✅ Sessão já estava ativa<br>";
}

// Teste 2: Configuração de banco
echo "<h2>2. Teste de Configuração</h2>";
try {
    require_once 'config/database.php';
    echo "✅ Arquivo de configuração carregado<br>";
} catch (Exception $e) {
    echo "❌ Erro ao carregar configuração: " . $e->getMessage() . "<br>";
}

// Teste 3: Conexão com banco
echo "<h2>3. Teste de Conexão</h2>";
try {
    $database = new Database();
    $db = $database->getConnection();
    if ($db) {
        echo "✅ Conexão com banco estabelecida<br>";
        
        // Teste de query
        $query = "SELECT COUNT(*) as total FROM usuarios";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "✅ Query executada. Total de usuários: " . $result['total'] . "<br>";
    } else {
        echo "❌ Falha na conexão com banco<br>";
    }
} catch (Exception $e) {
    echo "❌ Erro na conexão: " . $e->getMessage() . "<br>";
}

// Teste 4: Classes
echo "<h2>4. Teste de Classes</h2>";
try {
    require_once 'classes/User.php';
    require_once 'classes/Course.php';
    require_once 'classes/Classroom.php';
    echo "✅ Todas as classes carregadas<br>";
} catch (Exception $e) {
    echo "❌ Erro ao carregar classes: " . $e->getMessage() . "<br>";
}

// Teste 5: Funções de sessão
echo "<h2>5. Teste de Funções de Sessão</h2>";
try {
    require_once 'config/session.php';
    echo "✅ Funções de sessão carregadas<br>";
} catch (Exception $e) {
    echo "❌ Erro ao carregar funções de sessão: " . $e->getMessage() . "<br>";
}

echo "<hr>";
echo "<h2>🎯 Próximos Passos</h2>";
echo "<p><a href='login.php'>1. Testar Login</a></p>";
echo "<p><a href='dashboard.php'>2. Testar Dashboard</a></p>";
echo "<p><a href='teste-conexao.php'>3. Teste Detalhado de Conexão</a></p>";

if (isset($_SESSION['user_id'])) {
    echo "<p><strong>Usuário logado:</strong> " . $_SESSION['user_name'] . " (" . $_SESSION['user_type'] . ")</p>";
    echo "<p><a href='logout.php'>Sair</a></p>";
}
?>
