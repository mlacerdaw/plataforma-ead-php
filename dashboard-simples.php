<?php
// Dashboard simplificado para teste
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

echo "<h1>Dashboard Simplificado</h1>";

// Verificar se está logado
if (!isset($_SESSION['user_id'])) {
    echo "<p>❌ Usuário não está logado!</p>";
    echo "<p><a href='login.php'>Fazer Login</a></p>";
    exit();
}

echo "<p>✅ Usuário logado: " . $_SESSION['user_name'] . "</p>";
echo "<p>✅ Tipo: " . $_SESSION['user_type'] . "</p>";

// Testar conexão com banco
try {
    require_once 'config/database.php';
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db) {
        echo "<p>✅ Conexão com banco OK!</p>";
        
        // Contar usuários
        $query = "SELECT COUNT(*) as total FROM usuarios";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "<p>Total de usuários: " . $result['total'] . "</p>";
        
    } else {
        echo "<p>❌ Falha na conexão com banco!</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Erro no banco: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><a href='logout.php'>Sair</a></p>";
echo "<p><a href='dashboard.php'>Dashboard Completo</a></p>";
?>
