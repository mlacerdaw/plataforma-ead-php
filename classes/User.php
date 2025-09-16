<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/Security.php';

class User {
    private $conn;
    private $table_name = "usuarios";

    public $id;
    public $nome;
    public $email;
    public $senha;
    public $tipo;
    public $ativo;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Verificar login
    public function login($email, $senha) {
        $query = "SELECT id, nome, email, senha, tipo, ativo 
                  FROM " . $this->table_name . " 
                  WHERE email = :email AND ativo = 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if(password_verify($senha, $row['senha'])) {
                $this->id = $row['id'];
                $this->nome = $row['nome'];
                $this->email = $row['email'];
                $this->tipo = $row['tipo'];
                $this->ativo = $row['ativo'];
                return true;
            }
        }
        return false;
    }

    // Criar usuário
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET nome=:nome, email=:email, senha=:senha, tipo=:tipo";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitização usando a classe Security
        $this->nome = Security::sanitizeInput($this->nome, 'string');
        $this->email = Security::sanitizeInput($this->email, 'email');
        $this->senha = Security::hashPassword($this->senha);
        $this->tipo = Security::sanitizeInput($this->tipo, 'string');
        
        $stmt->bindParam(':nome', $this->nome);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':senha', $this->senha);
        $stmt->bindParam(':tipo', $this->tipo);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Listar todos os usuários
    public function read() {
        $query = "SELECT id, nome, email, tipo, ativo, data_criacao 
                  FROM " . $this->table_name . " 
                  ORDER BY data_criacao DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt;
    }

    // Buscar usuário por ID
    public function readOne() {
        $query = "SELECT id, nome, email, tipo, ativo 
                  FROM " . $this->table_name . " 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->nome = $row['nome'];
            $this->email = $row['email'];
            $this->tipo = $row['tipo'];
            $this->ativo = $row['ativo'];
            return true;
        }
        return false;
    }

    // Atualizar usuário
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET nome=:nome, email=:email, tipo=:tipo, ativo=:ativo 
                  WHERE id=:id";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitização usando a classe Security
        $this->nome = Security::sanitizeInput($this->nome, 'string');
        $this->email = Security::sanitizeInput($this->email, 'email');
        $this->tipo = Security::sanitizeInput($this->tipo, 'string');
        
        $stmt->bindParam(':nome', $this->nome);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':tipo', $this->tipo);
        $stmt->bindParam(':ativo', $this->ativo);
        $stmt->bindParam(':id', $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Deletar usuário
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>
