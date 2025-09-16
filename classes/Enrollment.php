<?php
require_once __DIR__ . '/../config/database.php';

class Enrollment {
    private $conn;
    private $table_name = "matriculas";
    private $courses_table = "cursos";
    private $users_table = "usuarios";
    private $classrooms_table = "turmas";

    public $id;
    public $aluno_id;
    public $curso_id;
    public $turma_id;
    public $data_matricula;
    public $status;
    public $data_inicio;
    public $data_fim;
    public $nota_final;
    public $certificado_emitido;
    public $data_certificado;
    public $observacoes;
    public $ativo;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Criar matrícula
    public function create() {
        // Verificar se já existe matrícula ativa
        if ($this->checkExistingEnrollment()) {
            return ['success' => false, 'message' => 'Aluno já matriculado neste curso'];
        }

        // Verificar vagas disponíveis
        if (!$this->checkAvailableSlots()) {
            return ['success' => false, 'message' => 'Não há vagas disponíveis'];
        }

        $query = "INSERT INTO " . $this->table_name . " 
                  SET aluno_id=:aluno_id, curso_id=:curso_id, turma_id=:turma_id,
                      data_matricula=:data_matricula, status=:status,
                      data_inicio=:data_inicio, data_fim=:data_fim,
                      observacoes=:observacoes, ativo=:ativo";
        
        $stmt = $this->conn->prepare($query);
        
        $this->data_matricula = $this->data_matricula ?? date('Y-m-d H:i:s');
        $this->status = $this->status ?? 'ativa';
        $this->data_inicio = $this->data_inicio ?? date('Y-m-d');
        $this->data_fim = $this->data_fim ?? null;
        $this->observacoes = $this->observacoes ?? null;
        $this->ativo = $this->ativo ?? true;
        
        $stmt->bindParam(':aluno_id', $this->aluno_id);
        $stmt->bindParam(':curso_id', $this->curso_id);
        $stmt->bindParam(':turma_id', $this->turma_id);
        $stmt->bindParam(':data_matricula', $this->data_matricula);
        $stmt->bindParam(':status', $this->status);
        $stmt->bindParam(':data_inicio', $this->data_inicio);
        $stmt->bindParam(':data_fim', $this->data_fim);
        $stmt->bindParam(':observacoes', $this->observacoes);
        $stmt->bindParam(':ativo', $this->ativo);
        
        if($stmt->execute()) {
            return ['success' => true, 'message' => 'Matrícula realizada com sucesso'];
        }
        return ['success' => false, 'message' => 'Erro ao realizar matrícula'];
    }

    // Verificar se já existe matrícula ativa
    private function checkExistingEnrollment() {
        $query = "SELECT id FROM " . $this->table_name . " 
                  WHERE aluno_id = :aluno_id AND curso_id = :curso_id 
                  AND status IN ('ativa', 'em_andamento') AND ativo = 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':aluno_id', $this->aluno_id);
        $stmt->bindParam(':curso_id', $this->curso_id);
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }

    // Verificar vagas disponíveis
    private function checkAvailableSlots() {
        if (!$this->turma_id) {
            return true; // Curso sem limite de vagas
        }

        $query = "SELECT 
                    t.vagas_maximas,
                    COUNT(m.id) as vagas_ocupadas
                  FROM " . $this->classrooms_table . " t
                  LEFT JOIN " . $this->table_name . " m ON t.id = m.turma_id 
                      AND m.status IN ('ativa', 'em_andamento') 
                      AND m.ativo = 1
                  WHERE t.id = :turma_id
                  GROUP BY t.id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':turma_id', $this->turma_id);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return $row['vagas_ocupadas'] < $row['vagas_maximas'];
        }
        
        return false;
    }

    // Listar matrículas do aluno
    public function readByStudent($aluno_id) {
        $query = "SELECT m.*, c.titulo as curso_titulo, c.descricao as curso_descricao,
                         c.imagem as curso_imagem, c.duracao as curso_duracao,
                         t.nome as turma_nome, t.data_inicio as turma_inicio,
                         t.data_fim as turma_fim
                  FROM " . $this->table_name . " m
                  LEFT JOIN " . $this->courses_table . " c ON m.curso_id = c.id
                  LEFT JOIN " . $this->classrooms_table . " t ON m.turma_id = t.id
                  WHERE m.aluno_id = :aluno_id AND m.ativo = 1
                  ORDER BY m.data_matricula DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':aluno_id', $aluno_id);
        $stmt->execute();
        
        return $stmt;
    }

    // Listar matrículas do curso
    public function readByCourse($curso_id) {
        $query = "SELECT m.*, u.nome as aluno_nome, u.email as aluno_email,
                         t.nome as turma_nome
                  FROM " . $this->table_name . " m
                  LEFT JOIN " . $this->users_table . " u ON m.aluno_id = u.id
                  LEFT JOIN " . $this->classrooms_table . " t ON m.turma_id = t.id
                  WHERE m.curso_id = :curso_id AND m.ativo = 1
                  ORDER BY m.data_matricula DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':curso_id', $curso_id);
        $stmt->execute();
        
        return $stmt;
    }

    // Buscar matrícula por ID
    public function readOne() {
        $query = "SELECT m.*, c.titulo as curso_titulo, u.nome as aluno_nome,
                         t.nome as turma_nome
                  FROM " . $this->table_name . " m
                  LEFT JOIN " . $this->courses_table . " c ON m.curso_id = c.id
                  LEFT JOIN " . $this->users_table . " u ON m.aluno_id = u.id
                  LEFT JOIN " . $this->classrooms_table . " t ON m.turma_id = t.id
                  WHERE m.id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->aluno_id = $row['aluno_id'];
            $this->curso_id = $row['curso_id'];
            $this->turma_id = $row['turma_id'];
            $this->data_matricula = $row['data_matricula'];
            $this->status = $row['status'];
            $this->data_inicio = $row['data_inicio'];
            $this->data_fim = $row['data_fim'];
            $this->nota_final = $row['nota_final'];
            $this->certificado_emitido = $row['certificado_emitido'];
            $this->data_certificado = $row['data_certificado'];
            $this->observacoes = $row['observacoes'];
            $this->ativo = $row['ativo'];
            return true;
        }
        return false;
    }

    // Atualizar matrícula
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET status=:status, data_inicio=:data_inicio, data_fim=:data_fim,
                      nota_final=:nota_final, certificado_emitido=:certificado_emitido,
                      data_certificado=:data_certificado, observacoes=:observacoes,
                      ativo=:ativo
                  WHERE id=:id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':status', $this->status);
        $stmt->bindParam(':data_inicio', $this->data_inicio);
        $stmt->bindParam(':data_fim', $this->data_fim);
        $stmt->bindParam(':nota_final', $this->nota_final);
        $stmt->bindParam(':certificado_emitido', $this->certificado_emitido);
        $stmt->bindParam(':data_certificado', $this->data_certificado);
        $stmt->bindParam(':observacoes', $this->observacoes);
        $stmt->bindParam(':ativo', $this->ativo);
        $stmt->bindParam(':id', $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Cancelar matrícula
    public function cancel() {
        $query = "UPDATE " . $this->table_name . " 
                  SET status = 'cancelada', data_fim = NOW() 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Concluir matrícula
    public function complete() {
        $query = "UPDATE " . $this->table_name . " 
                  SET status = 'concluida', data_fim = NOW() 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Deletar matrícula
    public function delete() {
        $query = "UPDATE " . $this->table_name . " 
                  SET ativo = 0 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Verificar se aluno está matriculado
    public function isEnrolled($aluno_id, $curso_id) {
        $query = "SELECT id FROM " . $this->table_name . " 
                  WHERE aluno_id = :aluno_id AND curso_id = :curso_id 
                  AND status IN ('ativa', 'em_andamento') AND ativo = 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':aluno_id', $aluno_id);
        $stmt->bindParam(':curso_id', $curso_id);
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }

    // Obter estatísticas de matrículas
    public function getStats($curso_id = null) {
        $where_clause = $curso_id ? "WHERE curso_id = :curso_id" : "";
        
        $query = "SELECT 
                    COUNT(*) as total_matriculas,
                    COUNT(CASE WHEN status = 'ativa' THEN 1 END) as matriculas_ativas,
                    COUNT(CASE WHEN status = 'concluida' THEN 1 END) as matriculas_concluidas,
                    COUNT(CASE WHEN status = 'cancelada' THEN 1 END) as matriculas_canceladas,
                    AVG(nota_final) as nota_media
                  FROM " . $this->table_name . " 
                  " . $where_clause . " AND ativo = 1";
        
        $stmt = $this->conn->prepare($query);
        if ($curso_id) {
            $stmt->bindParam(':curso_id', $curso_id);
        }
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Listar cursos disponíveis para matrícula
    public function getAvailableCourses($aluno_id) {
        $query = "SELECT c.*, 
                         COUNT(t.id) as turmas_disponiveis,
                         COUNT(CASE WHEN t.data_inicio > NOW() THEN 1 END) as turmas_futuras
                  FROM " . $this->courses_table . " c
                  LEFT JOIN " . $this->classrooms_table . " t ON c.id = t.curso_id 
                      AND t.ativo = 1
                  WHERE c.ativo = 1 
                    AND c.id NOT IN (
                        SELECT curso_id FROM " . $this->table_name . " 
                        WHERE aluno_id = :aluno_id 
                          AND status IN ('ativa', 'em_andamento') 
                          AND ativo = 1
                    )
                  GROUP BY c.id
                  ORDER BY c.titulo";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':aluno_id', $aluno_id);
        $stmt->execute();
        
        return $stmt;
    }

    // Obter histórico de matrículas
    public function getHistory($aluno_id) {
        $query = "SELECT m.*, c.titulo as curso_titulo, c.imagem as curso_imagem,
                         t.nome as turma_nome
                  FROM " . $this->table_name . " m
                  LEFT JOIN " . $this->courses_table . " c ON m.curso_id = c.id
                  LEFT JOIN " . $this->classrooms_table . " t ON m.turma_id = t.id
                  WHERE m.aluno_id = :aluno_id
                  ORDER BY m.data_matricula DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':aluno_id', $aluno_id);
        $stmt->execute();
        
        return $stmt;
    }

    // Enviar confirmação por email
    public function sendConfirmationEmail($aluno_email, $curso_titulo) {
        // Implementar envio de email
        $subject = "Confirmação de Matrícula - " . $curso_titulo;
        $message = "Sua matrícula foi realizada com sucesso!\n\n";
        $message .= "Curso: " . $curso_titulo . "\n";
        $message .= "Data: " . date('d/m/Y H:i') . "\n\n";
        $message .= "Acesse sua área do aluno para começar o curso.";
        
        $headers = "From: noreply@plataforma-ead.com\r\n";
        $headers .= "Reply-To: suporte@plataforma-ead.com\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
        
        return mail($aluno_email, $subject, $message, $headers);
    }

    // Obter próximas turmas
    public function getUpcomingClassrooms($curso_id) {
        $query = "SELECT * FROM " . $this->classrooms_table . " 
                  WHERE curso_id = :curso_id 
                    AND data_inicio > NOW() 
                    AND ativo = 1
                  ORDER BY data_inicio ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':curso_id', $curso_id);
        $stmt->execute();
        
        return $stmt;
    }

    // Verificar se pode cancelar matrícula
    public function canCancel() {
        if ($this->status !== 'ativa') {
            return false;
        }
        
        // Verificar se já passou da data de início
        if ($this->data_inicio && strtotime($this->data_inicio) < time()) {
            return false;
        }
        
        return true;
    }

    // Obter progresso da matrícula
    public function getProgress() {
        $query = "SELECT 
                    COUNT(a.id) as total_aulas,
                    COUNT(ap.id) as aulas_concluidas,
                    ROUND((COUNT(ap.id) / COUNT(a.id)) * 100, 2) as progresso_percentual
                  FROM " . $this->courses_table . " c
                  LEFT JOIN aulas a ON c.id = a.curso_id AND a.ativo = 1
                  LEFT JOIN aula_progresso ap ON a.id = ap.aula_id 
                      AND ap.aluno_id = :aluno_id 
                      AND ap.status = 'concluida'
                  WHERE c.id = :curso_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':aluno_id', $this->aluno_id);
        $stmt->bindParam(':curso_id', $this->curso_id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
