<?php
// Teste de conexão com o banco de dados
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Teste de Conexão - Plataforma EAD</h2>";

try {
    require_once 'config/database.php';
    
    echo "<p>✅ Arquivo de configuração carregado com sucesso!</p>";
    
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db) {
        echo "<p>✅ Conexão com o banco de dados estabelecida!</p>";
        
        // Testar uma query simples
        $query = "SELECT COUNT(*) as total FROM usuarios";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        echo "<p>✅ Query executada com sucesso! Total de usuários: " . $result['total'] . "</p>";
        
        // Listar usuários
        $query = "SELECT id, nome, email, tipo FROM usuarios";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "<h3>Usuários no banco:</h3>";
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>ID</th><th>Nome</th><th>Email</th><th>Tipo</th></tr>";
        foreach ($usuarios as $usuario) {
            echo "<tr>";
            echo "<td>" . $usuario['id'] . "</td>";
            echo "<td>" . $usuario['nome'] . "</td>";
            echo "<td>" . $usuario['email'] . "</td>";
            echo "<td>" . $usuario['tipo'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        
    } else {
        echo "<p>❌ Falha na conexão com o banco de dados!</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Erro: " . $e->getMessage() . "</p>";
    echo "<p>Arquivo: " . $e->getFile() . "</p>";
    echo "<p>Linha: " . $e->getLine() . "</p>";
}

echo "<hr>";
echo "<p><a href='login.php'>← Voltar para o Login</a></p>";
?>
