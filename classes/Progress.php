<?php
require_once __DIR__ . '/../config/database.php';

class Progress {
    private $conn;
    private $progress_table = "aula_progresso";
    private $lessons_table = "aulas";
    private $courses_table = "cursos";
    private $enrollments_table = "matriculas";
    private $users_table = "usuarios";

    public $id;
    public $aluno_id;
    public $aula_id;
    public $curso_id;
    public $status;
    public $progresso_percentual;
    public $tempo_assistido;
    public $data_inicio;
    public $data_conclusao;
    public $data_atualizacao;
    public $nota;
    public $observacoes;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Marcar aula como concluída
    public function markAsCompleted($aluno_id, $aula_id) {
        $query = "INSERT INTO " . $this->progress_table . " 
                  (aluno_id, aula_id, status, progresso_percentual, tempo_assistido, 
                   data_inicio, data_conclusao, data_atualizacao)
                  VALUES (:aluno_id, :aula_id, 'concluida', 100, :tempo_assistido, 
                          :data_inicio, :data_conclusao, NOW())
                  ON DUPLICATE KEY UPDATE
                  status = 'concluida',
                  progresso_percentual = 100,
                  tempo_assistido = :tempo_assistido,
                  data_conclusao = :data_conclusao,
                  data_atualizacao = NOW()";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':aluno_id', $aluno_id);
        $stmt->bindParam(':aula_id', $aula_id);
        $stmt->bindParam(':tempo_assistido', $this->tempo_assistido);
        $stmt->bindParam(':data_inicio', $this->data_inicio);
        $stmt->bindParam(':data_conclusao', $this->data_conclusao);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Atualizar progresso da aula
    public function updateLessonProgress($aluno_id, $aula_id, $progresso_data) {
        $query = "INSERT INTO " . $this->progress_table . " 
                  (aluno_id, aula_id, status, progresso_percentual, tempo_assistido, 
                   data_inicio, data_conclusao, data_atualizacao)
                  VALUES (:aluno_id, :aula_id, :status, :progresso_percentual, :tempo_assistido, 
                          :data_inicio, :data_conclusao, NOW())
                  ON DUPLICATE KEY UPDATE
                  status = VALUES(status),
                  progresso_percentual = VALUES(progresso_percentual),
                  tempo_assistido = VALUES(tempo_assistido),
                  data_conclusao = VALUES(data_conclusao),
                  data_atualizacao = NOW()";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':aluno_id', $aluno_id);
        $stmt->bindParam(':aula_id', $aula_id);
        $stmt->bindParam(':status', $progresso_data['status']);
        $stmt->bindParam(':progresso_percentual', $progresso_data['progresso_percentual']);
        $stmt->bindParam(':tempo_assistido', $progresso_data['tempo_assistido']);
        $stmt->bindParam(':data_inicio', $progresso_data['data_inicio']);
        $stmt->bindParam(':data_conclusao', $progresso_data['data_conclusao']);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Calcular progresso do curso
    public function calculateCourseProgress($aluno_id, $curso_id) {
        $query = "SELECT 
                    COUNT(a.id) as total_aulas,
                    COUNT(ap.id) as aulas_concluidas,
                    ROUND((COUNT(ap.id) / COUNT(a.id)) * 100, 2) as progresso_percentual,
                    SUM(ap.tempo_assistido) as tempo_total_assistido,
                    AVG(ap.progresso_percentual) as progresso_medio_aulas
                  FROM " . $this->courses_table . " c
                  LEFT JOIN " . $this->lessons_table . " a ON c.id = a.curso_id AND a.ativo = 1
                  LEFT JOIN " . $this->progress_table . " ap ON a.id = ap.aula_id 
                      AND ap.aluno_id = :aluno_id
                  WHERE c.id = :curso_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':aluno_id', $aluno_id);
        $stmt->bindParam(':curso_id', $curso_id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Obter progresso do aluno em uma aula específica
    public function getLessonProgress($aluno_id, $aula_id) {
        $query = "SELECT * FROM " . $this->progress_table . " 
                  WHERE aluno_id = :aluno_id AND aula_id = :aula_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':aluno_id', $aluno_id);
        $stmt->bindParam(':aula_id', $aula_id);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        return null;
    }

    // Obter progresso de todas as aulas do curso
    public function getCourseLessonsProgress($aluno_id, $curso_id) {
        $query = "SELECT a.id, a.titulo, a.ordem, a.video_duracao,
                         ap.status, ap.progresso_percentual, ap.tempo_assistido,
                         ap.data_inicio, ap.data_conclusao
                  FROM " . $this->lessons_table . " a
                  LEFT JOIN " . $this->progress_table . " ap ON a.id = ap.aula_id 
                      AND ap.aluno_id = :aluno_id
                  WHERE a.curso_id = :curso_id AND a.ativo = 1
                  ORDER BY a.ordem ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':aluno_id', $aluno_id);
        $stmt->bindParam(':curso_id', $curso_id);
        $stmt->execute();
        
        return $stmt;
    }

    // Obter estatísticas de progresso do aluno
    public function getStudentStats($aluno_id) {
        $query = "SELECT 
                    COUNT(DISTINCT ap.aula_id) as total_aulas_assistidas,
                    COUNT(DISTINCT CASE WHEN ap.status = 'concluida' THEN ap.aula_id END) as aulas_concluidas,
                    COUNT(DISTINCT e.curso_id) as cursos_matriculados,
                    COUNT(DISTINCT CASE WHEN e.status = 'concluida' THEN e.curso_id END) as cursos_concluidos,
                    SUM(ap.tempo_assistido) as tempo_total_estudo,
                    AVG(ap.progresso_percentual) as progresso_medio
                  FROM " . $this->progress_table . " ap
                  LEFT JOIN " . $this->lessons_table . " a ON ap.aula_id = a.id
                  LEFT JOIN " . $this->enrollments_table . " e ON a.curso_id = e.curso_id 
                      AND e.aluno_id = :aluno_id
                  WHERE ap.aluno_id = :aluno_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':aluno_id', $aluno_id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Obter progresso de todos os cursos do aluno
    public function getAllCoursesProgress($aluno_id) {
        $query = "SELECT c.id, c.titulo, c.imagem, c.duracao,
                         e.data_matricula, e.status as status_matricula,
                         COUNT(a.id) as total_aulas,
                         COUNT(ap.id) as aulas_concluidas,
                         ROUND((COUNT(ap.id) / COUNT(a.id)) * 100, 2) as progresso_percentual,
                         SUM(ap.tempo_assistido) as tempo_assistido
                  FROM " . $this->enrollments_table . " e
                  LEFT JOIN " . $this->courses_table . " c ON e.curso_id = c.id
                  LEFT JOIN " . $this->lessons_table . " a ON c.id = a.curso_id AND a.ativo = 1
                  LEFT JOIN " . $this->progress_table . " ap ON a.id = ap.aula_id 
                      AND ap.aluno_id = :aluno_id
                  WHERE e.aluno_id = :aluno_id AND e.ativo = 1
                  GROUP BY c.id, c.titulo, c.imagem, c.duracao, e.data_matricula, e.status
                  ORDER BY e.data_matricula DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':aluno_id', $aluno_id);
        $stmt->execute();
        
        return $stmt;
    }

    // Verificar se curso foi concluído
    public function isCourseCompleted($aluno_id, $curso_id) {
        $progress = $this->calculateCourseProgress($aluno_id, $curso_id);
        return $progress['progresso_percentual'] >= 100;
    }

    // Gerar certificado de conclusão
    public function generateCertificate($aluno_id, $curso_id) {
        // Verificar se curso foi concluído
        if (!$this->isCourseCompleted($aluno_id, $curso_id)) {
            return ['success' => false, 'message' => 'Curso não foi concluído'];
        }

        // Verificar se já existe certificado
        $query = "SELECT certificado_emitido FROM " . $this->enrollments_table . " 
                  WHERE aluno_id = :aluno_id AND curso_id = :curso_id 
                  AND certificado_emitido = 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':aluno_id', $aluno_id);
        $stmt->bindParam(':curso_id', $curso_id);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            return ['success' => false, 'message' => 'Certificado já foi emitido'];
        }

        // Marcar certificado como emitido
        $query = "UPDATE " . $this->enrollments_table . " 
                  SET certificado_emitido = 1, data_certificado = NOW() 
                  WHERE aluno_id = :aluno_id AND curso_id = :curso_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':aluno_id', $aluno_id);
        $stmt->bindParam(':curso_id', $curso_id);
        
        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Certificado gerado com sucesso'];
        }
        
        return ['success' => false, 'message' => 'Erro ao gerar certificado'];
    }

    // Obter tempo de estudo por período
    public function getStudyTimeByPeriod($aluno_id, $periodo = 'month') {
        $date_format = $periodo === 'day' ? '%Y-%m-%d' : 
                      ($periodo === 'week' ? '%Y-%u' : '%Y-%m');
        
        $query = "SELECT 
                    DATE_FORMAT(ap.data_atualizacao, :date_format) as periodo,
                    SUM(ap.tempo_assistido) as tempo_estudo,
                    COUNT(DISTINCT ap.aula_id) as aulas_assistidas
                  FROM " . $this->progress_table . " ap
                  WHERE ap.aluno_id = :aluno_id
                    AND ap.data_atualizacao >= DATE_SUB(NOW(), INTERVAL 1 YEAR)
                  GROUP BY DATE_FORMAT(ap.data_atualizacao, :date_format)
                  ORDER BY periodo DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':date_format', $date_format);
        $stmt->bindParam(':aluno_id', $aluno_id);
        $stmt->execute();
        
        return $stmt;
    }

    // Obter ranking de progresso
    public function getProgressRanking($curso_id = null, $limit = 10) {
        $where_clause = $curso_id ? "AND a.curso_id = :curso_id" : "";
        
        $query = "SELECT 
                    u.nome, u.email,
                    COUNT(DISTINCT ap.aula_id) as aulas_concluidas,
                    SUM(ap.tempo_assistido) as tempo_estudo,
                    AVG(ap.progresso_percentual) as progresso_medio
                  FROM " . $this->progress_table . " ap
                  LEFT JOIN " . $this->lessons_table . " a ON ap.aula_id = a.id
                  LEFT JOIN " . $this->users_table . " u ON ap.aluno_id = u.id
                  WHERE ap.status = 'concluida' " . $where_clause . "
                  GROUP BY u.id, u.nome, u.email
                  ORDER BY aulas_concluidas DESC, tempo_estudo DESC
                  LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        if ($curso_id) {
            $stmt->bindParam(':curso_id', $curso_id);
        }
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt;
    }

    // Obter relatório de progresso detalhado
    public function getDetailedReport($aluno_id, $curso_id) {
        $query = "SELECT 
                    c.titulo as curso_titulo,
                    u.nome as aluno_nome,
                    COUNT(a.id) as total_aulas,
                    COUNT(ap.id) as aulas_iniciadas,
                    COUNT(CASE WHEN ap.status = 'concluida' THEN 1 END) as aulas_concluidas,
                    ROUND((COUNT(CASE WHEN ap.status = 'concluida' THEN 1 END) / COUNT(a.id)) * 100, 2) as progresso_percentual,
                    SUM(ap.tempo_assistido) as tempo_total_estudo,
                    MIN(ap.data_inicio) as data_inicio_curso,
                    MAX(ap.data_conclusao) as data_ultima_aula,
                    AVG(ap.progresso_percentual) as progresso_medio_aulas
                  FROM " . $this->courses_table . " c
                  LEFT JOIN " . $this->lessons_table . " a ON c.id = a.curso_id AND a.ativo = 1
                  LEFT JOIN " . $this->progress_table . " ap ON a.id = ap.aula_id AND ap.aluno_id = :aluno_id
                  LEFT JOIN " . $this->users_table . " u ON u.id = :aluno_id
                  WHERE c.id = :curso_id
                  GROUP BY c.id, c.titulo, u.nome";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':aluno_id', $aluno_id);
        $stmt->bindParam(':curso_id', $curso_id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Resetar progresso de uma aula
    public function resetLessonProgress($aluno_id, $aula_id) {
        $query = "DELETE FROM " . $this->progress_table . " 
                  WHERE aluno_id = :aluno_id AND aula_id = :aula_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':aluno_id', $aluno_id);
        $stmt->bindParam(':aula_id', $aula_id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Obter próximas aulas recomendadas
    public function getRecommendedLessons($aluno_id, $curso_id, $limit = 5) {
        $query = "SELECT a.id, a.titulo, a.descricao, a.ordem, a.video_duracao
                  FROM " . $this->lessons_table . " a
                  LEFT JOIN " . $this->progress_table . " ap ON a.id = ap.aula_id 
                      AND ap.aluno_id = :aluno_id
                  WHERE a.curso_id = :curso_id 
                    AND a.ativo = 1
                    AND (ap.id IS NULL OR ap.status != 'concluida')
                  ORDER BY a.ordem ASC
                  LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':aluno_id', $aluno_id);
        $stmt->bindParam(':curso_id', $curso_id);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt;
    }

    // Formatar tempo de estudo
    public function formatStudyTime($seconds) {
        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        $seconds = $seconds % 60;
        
        if ($hours > 0) {
            return sprintf('%dh %dm %ds', $hours, $minutes, $seconds);
        } elseif ($minutes > 0) {
            return sprintf('%dm %ds', $minutes, $seconds);
        } else {
            return sprintf('%ds', $seconds);
        }
    }
}
?>
