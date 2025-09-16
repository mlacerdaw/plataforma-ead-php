<?php
require_once __DIR__ . '/../config/database.php';

class Quiz {
    private $conn;
    private $quiz_table = "quizzes";
    private $questions_table = "quiz_questoes";
    private $answers_table = "quiz_respostas";
    private $attempts_table = "quiz_tentativas";
    private $courses_table = "cursos";
    private $users_table = "usuarios";

    public $id;
    public $titulo;
    public $descricao;
    public $curso_id;
    public $tipo;
    public $tempo_limite;
    public $tentativas_maximas;
    public $nota_minima;
    public $peso;
    public $ordem;
    public $ativo;
    public $data_criacao;
    public $data_inicio;
    public $data_fim;
    public $instrucoes;
    public $permitir_revisao;
    public $mostrar_respostas;
    public $aleatorizar_questoes;
    public $aleatorizar_alternativas;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Criar quiz
    public function create() {
        $query = "INSERT INTO " . $this->quiz_table . " 
                  SET titulo=:titulo, descricao=:descricao, curso_id=:curso_id,
                      tipo=:tipo, tempo_limite=:tempo_limite, tentativas_maximas=:tentativas_maximas,
                      nota_minima=:nota_minima, peso=:peso, ordem=:ordem, ativo=:ativo,
                      data_inicio=:data_inicio, data_fim=:data_fim, instrucoes=:instrucoes,
                      permitir_revisao=:permitir_revisao, mostrar_respostas=:mostrar_respostas,
                      aleatorizar_questoes=:aleatorizar_questoes, aleatorizar_alternativas=:aleatorizar_alternativas";
        
        $stmt = $this->conn->prepare($query);
        
        $this->titulo = htmlspecialchars(strip_tags($this->titulo));
        $this->descricao = htmlspecialchars(strip_tags($this->descricao));
        $this->instrucoes = $this->instrucoes ?? null;
        $this->tipo = $this->tipo ?? 'avaliacao';
        $this->tempo_limite = $this->tempo_limite ?? null;
        $this->tentativas_maximas = $this->tentativas_maximas ?? 1;
        $this->nota_minima = $this->nota_minima ?? 70;
        $this->peso = $this->peso ?? 1;
        $this->ordem = $this->ordem ?? 0;
        $this->ativo = $this->ativo ?? true;
        $this->data_inicio = $this->data_inicio ?? null;
        $this->data_fim = $this->data_fim ?? null;
        $this->permitir_revisao = $this->permitir_revisao ?? true;
        $this->mostrar_respostas = $this->mostrar_respostas ?? true;
        $this->aleatorizar_questoes = $this->aleatorizar_questoes ?? false;
        $this->aleatorizar_alternativas = $this->aleatorizar_alternativas ?? false;
        
        $stmt->bindParam(':titulo', $this->titulo);
        $stmt->bindParam(':descricao', $this->descricao);
        $stmt->bindParam(':curso_id', $this->curso_id);
        $stmt->bindParam(':tipo', $this->tipo);
        $stmt->bindParam(':tempo_limite', $this->tempo_limite);
        $stmt->bindParam(':tentativas_maximas', $this->tentativas_maximas);
        $stmt->bindParam(':nota_minima', $this->nota_minima);
        $stmt->bindParam(':peso', $this->peso);
        $stmt->bindParam(':ordem', $this->ordem);
        $stmt->bindParam(':ativo', $this->ativo);
        $stmt->bindParam(':data_inicio', $this->data_inicio);
        $stmt->bindParam(':data_fim', $this->data_fim);
        $stmt->bindParam(':instrucoes', $this->instrucoes);
        $stmt->bindParam(':permitir_revisao', $this->permitir_revisao);
        $stmt->bindParam(':mostrar_respostas', $this->mostrar_respostas);
        $stmt->bindParam(':aleatorizar_questoes', $this->aleatorizar_questoes);
        $stmt->bindParam(':aleatorizar_alternativas', $this->aleatorizar_alternativas);
        
        if($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    // Listar quizzes
    public function read() {
        $query = "SELECT q.*, c.titulo as curso_titulo
                  FROM " . $this->quiz_table . " q
                  LEFT JOIN " . $this->courses_table . " c ON q.curso_id = c.id
                  ORDER BY q.ordem ASC, q.data_criacao DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt;
    }

    // Buscar quiz por ID
    public function readOne() {
        $query = "SELECT q.*, c.titulo as curso_titulo
                  FROM " . $this->quiz_table . " q
                  LEFT JOIN " . $this->courses_table . " c ON q.curso_id = c.id
                  WHERE q.id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->titulo = $row['titulo'];
            $this->descricao = $row['descricao'];
            $this->curso_id = $row['curso_id'];
            $this->tipo = $row['tipo'];
            $this->tempo_limite = $row['tempo_limite'];
            $this->tentativas_maximas = $row['tentativas_maximas'];
            $this->nota_minima = $row['nota_minima'];
            $this->peso = $row['peso'];
            $this->ordem = $row['ordem'];
            $this->ativo = $row['ativo'];
            $this->data_criacao = $row['data_criacao'];
            $this->data_inicio = $row['data_inicio'];
            $this->data_fim = $row['data_fim'];
            $this->instrucoes = $row['instrucoes'];
            $this->permitir_revisao = $row['permitir_revisao'];
            $this->mostrar_respostas = $row['mostrar_respostas'];
            $this->aleatorizar_questoes = $row['aleatorizar_questoes'];
            $this->aleatorizar_alternativas = $row['aleatorizar_alternativas'];
            return true;
        }
        return false;
    }

    // Atualizar quiz
    public function update() {
        $query = "UPDATE " . $this->quiz_table . " 
                  SET titulo=:titulo, descricao=:descricao, curso_id=:curso_id,
                      tipo=:tipo, tempo_limite=:tempo_limite, tentativas_maximas=:tentativas_maximas,
                      nota_minima=:nota_minima, peso=:peso, ordem=:ordem, ativo=:ativo,
                      data_inicio=:data_inicio, data_fim=:data_fim, instrucoes=:instrucoes,
                      permitir_revisao=:permitir_revisao, mostrar_respostas=:mostrar_respostas,
                      aleatorizar_questoes=:aleatorizar_questoes, aleatorizar_alternativas=:aleatorizar_alternativas
                  WHERE id=:id";
        
        $stmt = $this->conn->prepare($query);
        
        $this->titulo = htmlspecialchars(strip_tags($this->titulo));
        $this->descricao = htmlspecialchars(strip_tags($this->descricao));
        $this->instrucoes = $this->instrucoes ?? null;
        
        $stmt->bindParam(':titulo', $this->titulo);
        $stmt->bindParam(':descricao', $this->descricao);
        $stmt->bindParam(':curso_id', $this->curso_id);
        $stmt->bindParam(':tipo', $this->tipo);
        $stmt->bindParam(':tempo_limite', $this->tempo_limite);
        $stmt->bindParam(':tentativas_maximas', $this->tentativas_maximas);
        $stmt->bindParam(':nota_minima', $this->nota_minima);
        $stmt->bindParam(':peso', $this->peso);
        $stmt->bindParam(':ordem', $this->ordem);
        $stmt->bindParam(':ativo', $this->ativo);
        $stmt->bindParam(':data_inicio', $this->data_inicio);
        $stmt->bindParam(':data_fim', $this->data_fim);
        $stmt->bindParam(':instrucoes', $this->instrucoes);
        $stmt->bindParam(':permitir_revisao', $this->permitir_revisao);
        $stmt->bindParam(':mostrar_respostas', $this->mostrar_respostas);
        $stmt->bindParam(':aleatorizar_questoes', $this->aleatorizar_questoes);
        $stmt->bindParam(':aleatorizar_alternativas', $this->aleatorizar_alternativas);
        $stmt->bindParam(':id', $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Deletar quiz
    public function delete() {
        $query = "UPDATE " . $this->quiz_table . " SET ativo = 0 WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Listar quizzes por curso
    public function getByCourse($curso_id) {
        $query = "SELECT q.*, c.titulo as curso_titulo
                  FROM " . $this->quiz_table . " q
                  LEFT JOIN " . $this->courses_table . " c ON q.curso_id = c.id
                  WHERE q.curso_id = :curso_id AND q.ativo = 1
                  ORDER BY q.ordem ASC, q.data_criacao DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':curso_id', $curso_id);
        $stmt->execute();
        
        return $stmt;
    }

    // Obter questões do quiz
    public function getQuestions($quiz_id) {
        $query = "SELECT * FROM " . $this->questions_table . " 
                  WHERE quiz_id = :quiz_id AND ativo = 1
                  ORDER BY ordem ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':quiz_id', $quiz_id);
        $stmt->execute();
        
        return $stmt;
    }

    // Adicionar questão ao quiz
    public function addQuestion($question_data) {
        $query = "INSERT INTO " . $this->questions_table . " 
                  SET quiz_id=:quiz_id, pergunta=:pergunta, tipo=:tipo, 
                      pontuacao=:pontuacao, ordem=:ordem, ativo=:ativo,
                      explicacao=:explicacao, midia=:midia";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':quiz_id', $question_data['quiz_id']);
        $stmt->bindParam(':pergunta', $question_data['pergunta']);
        $stmt->bindParam(':tipo', $question_data['tipo']);
        $stmt->bindParam(':pontuacao', $question_data['pontuacao']);
        $stmt->bindParam(':ordem', $question_data['ordem']);
        $stmt->bindParam(':ativo', $question_data['ativo']);
        $stmt->bindParam(':explicacao', $question_data['explicacao']);
        $stmt->bindParam(':midia', $question_data['midia']);
        
        if($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    // Obter alternativas de uma questão
    public function getQuestionAlternatives($question_id) {
        $query = "SELECT * FROM " . $this->answers_table . " 
                  WHERE questao_id = :questao_id AND ativo = 1
                  ORDER BY ordem ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':questao_id', $question_id);
        $stmt->execute();
        
        return $stmt;
    }

    // Adicionar alternativa à questão
    public function addAlternative($alternative_data) {
        $query = "INSERT INTO " . $this->answers_table . " 
                  SET questao_id=:questao_id, texto=:texto, correta=:correta, 
                      ordem=:ordem, ativo=:ativo";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':questao_id', $alternative_data['questao_id']);
        $stmt->bindParam(':texto', $alternative_data['texto']);
        $stmt->bindParam(':correta', $alternative_data['correta']);
        $stmt->bindParam(':ordem', $alternative_data['ordem']);
        $stmt->bindParam(':ativo', $alternative_data['ativo']);
        
        if($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    // Iniciar tentativa de quiz
    public function startAttempt($aluno_id, $quiz_id) {
        // Verificar se ainda pode fazer tentativas
        $attempts = $this->getAttemptsCount($aluno_id, $quiz_id);
        if ($attempts >= $this->tentativas_maximas) {
            return ['success' => false, 'message' => 'Número máximo de tentativas excedido'];
        }

        // Verificar se está no período válido
        if (!$this->isQuizAvailable()) {
            return ['success' => false, 'message' => 'Quiz não está disponível no momento'];
        }

        $query = "INSERT INTO " . $this->attempts_table . " 
                  SET aluno_id=:aluno_id, quiz_id=:quiz_id, data_inicio=NOW(), 
                      status='em_andamento', tempo_restante=:tempo_limite";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':aluno_id', $aluno_id);
        $stmt->bindParam(':quiz_id', $quiz_id);
        $stmt->bindParam(':tempo_limite', $this->tempo_limite);
        
        if($stmt->execute()) {
            return ['success' => true, 'attempt_id' => $this->conn->lastInsertId()];
        }
        return ['success' => false, 'message' => 'Erro ao iniciar tentativa'];
    }

    // Salvar resposta
    public function saveAnswer($attempt_id, $questao_id, $resposta) {
        $query = "INSERT INTO quiz_respostas_tentativa 
                  (tentativa_id, questao_id, resposta, data_resposta)
                  VALUES (:tentativa_id, :questao_id, :resposta, NOW())
                  ON DUPLICATE KEY UPDATE
                  resposta = :resposta, data_resposta = NOW()";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':tentativa_id', $attempt_id);
        $stmt->bindParam(':questao_id', $questao_id);
        $stmt->bindParam(':resposta', $resposta);
        
        return $stmt->execute();
    }

    // Finalizar tentativa
    public function finishAttempt($attempt_id) {
        // Calcular nota
        $nota = $this->calculateScore($attempt_id);
        
        $query = "UPDATE " . $this->attempts_table . " 
                  SET status='concluida', data_fim=NOW(), nota=:nota
                  WHERE id=:attempt_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nota', $nota);
        $stmt->bindParam(':attempt_id', $attempt_id);
        
        if($stmt->execute()) {
            return ['success' => true, 'nota' => $nota];
        }
        return ['success' => false, 'message' => 'Erro ao finalizar tentativa'];
    }

    // Calcular pontuação
    private function calculateScore($attempt_id) {
        $query = "SELECT 
                    SUM(q.pontuacao) as total_pontos,
                    SUM(CASE WHEN qr.correta = 1 THEN q.pontuacao ELSE 0 END) as pontos_obtidos
                  FROM quiz_respostas_tentativa qrt
                  LEFT JOIN " . $this->questions_table . " q ON qrt.questao_id = q.id
                  LEFT JOIN " . $this->answers_table . " qr ON q.id = qr.questao_id 
                      AND qr.texto = qrt.resposta
                  WHERE qrt.tentativa_id = :attempt_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':attempt_id', $attempt_id);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result['total_pontos'] > 0) {
            return round(($result['pontos_obtidos'] / $result['total_pontos']) * 100, 2);
        }
        
        return 0;
    }

    // Obter tentativas do aluno
    public function getStudentAttempts($aluno_id, $quiz_id = null) {
        $where_clause = $quiz_id ? "AND qt.quiz_id = :quiz_id" : "";
        
        $query = "SELECT qt.*, q.titulo as quiz_titulo, c.titulo as curso_titulo
                  FROM " . $this->attempts_table . " qt
                  LEFT JOIN " . $this->quiz_table . " q ON qt.quiz_id = q.id
                  LEFT JOIN " . $this->courses_table . " c ON q.curso_id = c.id
                  WHERE qt.aluno_id = :aluno_id " . $where_clause . "
                  ORDER BY qt.data_inicio DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':aluno_id', $aluno_id);
        if ($quiz_id) {
            $stmt->bindParam(':quiz_id', $quiz_id);
        }
        $stmt->execute();
        
        return $stmt;
    }

    // Verificar se quiz está disponível
    private function isQuizAvailable() {
        $now = date('Y-m-d H:i:s');
        
        if ($this->data_inicio && $now < $this->data_inicio) {
            return false;
        }
        
        if ($this->data_fim && $now > $this->data_fim) {
            return false;
        }
        
        return $this->ativo;
    }

    // Obter contagem de tentativas
    private function getAttemptsCount($aluno_id, $quiz_id) {
        $query = "SELECT COUNT(*) as total FROM " . $this->attempts_table . " 
                  WHERE aluno_id = :aluno_id AND quiz_id = :quiz_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':aluno_id', $aluno_id);
        $stmt->bindParam(':quiz_id', $quiz_id);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }

    // Obter estatísticas do quiz
    public function getQuizStats($quiz_id) {
        $query = "SELECT 
                    COUNT(DISTINCT qt.aluno_id) as total_alunos,
                    COUNT(qt.id) as total_tentativas,
                    AVG(qt.nota) as nota_media,
                    MAX(qt.nota) as nota_maxima,
                    MIN(qt.nota) as nota_minima,
                    COUNT(CASE WHEN qt.nota >= q.nota_minima THEN 1 END) as aprovacoes
                  FROM " . $this->attempts_table . " qt
                  LEFT JOIN " . $this->quiz_table . " q ON qt.quiz_id = q.id
                  WHERE qt.quiz_id = :quiz_id AND qt.status = 'concluida'";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':quiz_id', $quiz_id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Obter relatório detalhado
    public function getDetailedReport($quiz_id) {
        $query = "SELECT 
                    u.nome as aluno_nome,
                    u.email as aluno_email,
                    qt.nota,
                    qt.data_inicio,
                    qt.data_fim,
                    TIMESTAMPDIFF(MINUTE, qt.data_inicio, qt.data_fim) as tempo_gasto
                  FROM " . $this->attempts_table . " qt
                  LEFT JOIN " . $this->users_table . " u ON qt.aluno_id = u.id
                  WHERE qt.quiz_id = :quiz_id AND qt.status = 'concluida'
                  ORDER BY qt.nota DESC, qt.data_fim DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':quiz_id', $quiz_id);
        $stmt->execute();
        
        return $stmt;
    }

    // Formatar tempo
    public function formatTime($minutes) {
        if ($minutes < 60) {
            return $minutes . ' min';
        } else {
            $hours = floor($minutes / 60);
            $mins = $minutes % 60;
            return $hours . 'h ' . $mins . 'min';
        }
    }

    // Verificar se aluno pode fazer o quiz
    public function canStudentTakeQuiz($aluno_id, $quiz_id) {
        // Verificar se está matriculado no curso
        $query = "SELECT COUNT(*) as matriculado FROM matriculas m
                  LEFT JOIN " . $this->quiz_table . " q ON m.curso_id = q.curso_id
                  WHERE m.aluno_id = :aluno_id AND q.id = :quiz_id 
                  AND m.status IN ('ativa', 'em_andamento') AND m.ativo = 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':aluno_id', $aluno_id);
        $stmt->bindParam(':quiz_id', $quiz_id);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['matriculado'] > 0;
    }
}
?>
