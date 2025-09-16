<?php
require_once __DIR__ . '/../config/database.php';

class Classroom {
    private $conn;
    private $table_name = "turmas";

    public $id;
    public $curso_id;
    public $nome;
    public $data_inicio;
    public $data_fim;
    public $max_alunos;
    public $ativo;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Criar turma
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET curso_id=:curso_id, nome=:nome, data_inicio=:data_inicio, 
                      data_fim=:data_fim, max_alunos=:max_alunos";
        
        $stmt = $this->conn->prepare($query);
        
        $this->curso_id = htmlspecialchars(strip_tags($this->curso_id));
        $this->nome = htmlspecialchars(strip_tags($this->nome));
        $this->data_inicio = htmlspecialchars(strip_tags($this->data_inicio));
        $this->data_fim = htmlspecialchars(strip_tags($this->data_fim));
        $this->max_alunos = htmlspecialchars(strip_tags($this->max_alunos));
        
        $stmt->bindParam(':curso_id', $this->curso_id);
        $stmt->bindParam(':nome', $this->nome);
        $stmt->bindParam(':data_inicio', $this->data_inicio);
        $stmt->bindParam(':data_fim', $this->data_fim);
        $stmt->bindParam(':max_alunos', $this->max_alunos);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Listar todas as turmas com informações do curso
    public function read() {
        $query = "SELECT t.id, t.nome, t.data_inicio, t.data_fim, t.max_alunos, t.ativo, t.data_criacao,
                         c.titulo as curso_titulo
                  FROM " . $this->table_name . " t
                  LEFT JOIN cursos c ON t.curso_id = c.id
                  ORDER BY t.data_criacao DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt;
    }

    // Buscar turma por ID
    public function readOne() {
        $query = "SELECT t.id, t.curso_id, t.nome, t.data_inicio, t.data_fim, t.max_alunos, t.ativo,
                         c.titulo as curso_titulo
                  FROM " . $this->table_name . " t
                  LEFT JOIN cursos c ON t.curso_id = c.id
                  WHERE t.id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->curso_id = $row['curso_id'];
            $this->nome = $row['nome'];
            $this->data_inicio = $row['data_inicio'];
            $this->data_fim = $row['data_fim'];
            $this->max_alunos = $row['max_alunos'];
            $this->ativo = $row['ativo'];
            return $row;
        }
        return false;
    }

    // Atualizar turma
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET curso_id=:curso_id, nome=:nome, data_inicio=:data_inicio, 
                      data_fim=:data_fim, max_alunos=:max_alunos, ativo=:ativo 
                  WHERE id=:id";
        
        $stmt = $this->conn->prepare($query);
        
        $this->curso_id = htmlspecialchars(strip_tags($this->curso_id));
        $this->nome = htmlspecialchars(strip_tags($this->nome));
        $this->data_inicio = htmlspecialchars(strip_tags($this->data_inicio));
        $this->data_fim = htmlspecialchars(strip_tags($this->data_fim));
        $this->max_alunos = htmlspecialchars(strip_tags($this->max_alunos));
        
        $stmt->bindParam(':curso_id', $this->curso_id);
        $stmt->bindParam(':nome', $this->nome);
        $stmt->bindParam(':data_inicio', $this->data_inicio);
        $stmt->bindParam(':data_fim', $this->data_fim);
        $stmt->bindParam(':max_alunos', $this->max_alunos);
        $stmt->bindParam(':ativo', $this->ativo);
        $stmt->bindParam(':id', $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Deletar turma
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Listar alunos de uma turma
    public function getStudents() {
        $query = "SELECT u.id, u.nome, u.email, m.data_matricula, m.status
                  FROM usuarios u
                  INNER JOIN matriculas m ON u.id = m.aluno_id
                  WHERE m.turma_id = :turma_id
                  ORDER BY m.data_matricula DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':turma_id', $this->id);
        $stmt->execute();
        
        return $stmt;
    }

    // Contar alunos matriculados
    public function countStudents() {
        $query = "SELECT COUNT(*) as total 
                  FROM matriculas 
                  WHERE turma_id = :turma_id AND status = 'ativa'";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':turma_id', $this->id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
}
?>
