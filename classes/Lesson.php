<?php
require_once __DIR__ . '/../config/database.php';

class Lesson {
    private $conn;
    private $table_name = "aulas";
    private $materiais_table = "aula_materiais";
    private $progresso_table = "aula_progresso";

    public $id;
    public $curso_id;
    public $titulo;
    public $descricao;
    public $ordem;
    public $conteudo;
    public $video_url;
    public $video_arquivo;
    public $video_duracao;
    public $material_arquivo;
    public $material_tipo;
    public $material_tamanho;
    public $status;
    public $data_publicacao;
    public $visualizacoes;
    public $tipo_aula;
    public $ativo;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Criar aula
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET curso_id=:curso_id, titulo=:titulo, descricao=:descricao, 
                      ordem=:ordem, conteudo=:conteudo, video_url=:video_url,
                      video_arquivo=:video_arquivo, video_duracao=:video_duracao,
                      material_arquivo=:material_arquivo, material_tipo=:material_tipo,
                      material_tamanho=:material_tamanho, status=:status,
                      tipo_aula=:tipo_aula, ativo=:ativo";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitizar dados
        $this->titulo = htmlspecialchars(strip_tags($this->titulo));
        $this->descricao = htmlspecialchars(strip_tags($this->descricao));
        $this->conteudo = $this->conteudo ?? null;
        $this->video_url = $this->video_url ?? null;
        $this->video_arquivo = $this->video_arquivo ?? null;
        $this->video_duracao = $this->video_duracao ?? null;
        $this->material_arquivo = $this->material_arquivo ?? null;
        $this->material_tipo = $this->material_tipo ?? null;
        $this->material_tamanho = $this->material_tamanho ?? null;
        $this->status = $this->status ?? 'rascunho';
        $this->tipo_aula = $this->tipo_aula ?? 'video';
        $this->ativo = $this->ativo ?? true;
        
        $stmt->bindParam(':curso_id', $this->curso_id);
        $stmt->bindParam(':titulo', $this->titulo);
        $stmt->bindParam(':descricao', $this->descricao);
        $stmt->bindParam(':ordem', $this->ordem);
        $stmt->bindParam(':conteudo', $this->conteudo);
        $stmt->bindParam(':video_url', $this->video_url);
        $stmt->bindParam(':video_arquivo', $this->video_arquivo);
        $stmt->bindParam(':video_duracao', $this->video_duracao);
        $stmt->bindParam(':material_arquivo', $this->material_arquivo);
        $stmt->bindParam(':material_tipo', $this->material_tipo);
        $stmt->bindParam(':material_tamanho', $this->material_tamanho);
        $stmt->bindParam(':status', $this->status);
        $stmt->bindParam(':tipo_aula', $this->tipo_aula);
        $stmt->bindParam(':ativo', $this->ativo);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Listar todas as aulas de um curso
    public function readByCourse($curso_id) {
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE curso_id = :curso_id AND ativo = 1 
                  ORDER BY ordem ASC, data_criacao ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':curso_id', $curso_id);
        $stmt->execute();
        
        return $stmt;
    }

    // Buscar aula por ID
    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->curso_id = $row['curso_id'];
            $this->titulo = $row['titulo'];
            $this->descricao = $row['descricao'];
            $this->ordem = $row['ordem'];
            $this->conteudo = $row['conteudo'];
            $this->video_url = $row['video_url'];
            $this->video_arquivo = $row['video_arquivo'];
            $this->video_duracao = $row['video_duracao'];
            $this->material_arquivo = $row['material_arquivo'];
            $this->material_tipo = $row['material_tipo'];
            $this->material_tamanho = $row['material_tamanho'];
            $this->status = $row['status'];
            $this->data_publicacao = $row['data_publicacao'];
            $this->visualizacoes = $row['visualizacoes'];
            $this->tipo_aula = $row['tipo_aula'];
            $this->ativo = $row['ativo'];
            return true;
        }
        return false;
    }

    // Atualizar aula
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET titulo=:titulo, descricao=:descricao, ordem=:ordem, 
                      conteudo=:conteudo, video_url=:video_url, video_arquivo=:video_arquivo,
                      video_duracao=:video_duracao, material_arquivo=:material_arquivo,
                      material_tipo=:material_tipo, material_tamanho=:material_tamanho,
                      status=:status, tipo_aula=:tipo_aula, ativo=:ativo
                  WHERE id=:id";
        
        $stmt = $this->conn->prepare($query);
        
        $this->titulo = htmlspecialchars(strip_tags($this->titulo));
        $this->descricao = htmlspecialchars(strip_tags($this->descricao));
        $this->conteudo = $this->conteudo ?? null;
        $this->video_url = $this->video_url ?? null;
        $this->video_arquivo = $this->video_arquivo ?? null;
        $this->video_duracao = $this->video_duracao ?? null;
        $this->material_arquivo = $this->material_arquivo ?? null;
        $this->material_tipo = $this->material_tipo ?? null;
        $this->material_tamanho = $this->material_tamanho ?? null;
        $this->status = $this->status ?? 'rascunho';
        $this->tipo_aula = $this->tipo_aula ?? 'video';
        $this->ativo = $this->ativo ?? true;
        
        $stmt->bindParam(':titulo', $this->titulo);
        $stmt->bindParam(':descricao', $this->descricao);
        $stmt->bindParam(':ordem', $this->ordem);
        $stmt->bindParam(':conteudo', $this->conteudo);
        $stmt->bindParam(':video_url', $this->video_url);
        $stmt->bindParam(':video_arquivo', $this->video_arquivo);
        $stmt->bindParam(':video_duracao', $this->video_duracao);
        $stmt->bindParam(':material_arquivo', $this->material_arquivo);
        $stmt->bindParam(':material_tipo', $this->material_tipo);
        $stmt->bindParam(':material_tamanho', $this->material_tamanho);
        $stmt->bindParam(':status', $this->status);
        $stmt->bindParam(':tipo_aula', $this->tipo_aula);
        $stmt->bindParam(':ativo', $this->ativo);
        $stmt->bindParam(':id', $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Deletar aula
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Publicar aula
    public function publish() {
        $query = "UPDATE " . $this->table_name . " 
                  SET status = 'publicado', data_publicacao = NOW() 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Arquivar aula
    public function archive() {
        $query = "UPDATE " . $this->table_name . " 
                  SET status = 'arquivado' 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Reordenar aulas
    public function reorder($aulas_ordem) {
        $this->conn->beginTransaction();
        
        try {
            foreach($aulas_ordem as $index => $aula_id) {
                $query = "UPDATE " . $this->table_name . " 
                          SET ordem = :ordem 
                          WHERE id = :id";
                $stmt = $this->conn->prepare($query);
                $stmt->bindParam(':ordem', $index + 1);
                $stmt->bindParam(':id', $aula_id);
                $stmt->execute();
            }
            
            $this->conn->commit();
            return true;
        } catch(Exception $e) {
            $this->conn->rollback();
            return false;
        }
    }

    // Upload de vídeo
    public function uploadVideo($file) {
        $upload_dir = __DIR__ . '/../uploads/lessons/videos/';
        $allowed_types = ['video/mp4', 'video/avi', 'video/mov', 'video/wmv', 'video/webm'];
        $max_size = 500 * 1024 * 1024; // 500MB

        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        if (!in_array($file['type'], $allowed_types)) {
            return ['success' => false, 'message' => 'Tipo de arquivo de vídeo não permitido'];
        }

        if ($file['size'] > $max_size) {
            return ['success' => false, 'message' => 'Arquivo de vídeo muito grande (máximo 500MB)'];
        }

        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'video_' . uniqid() . '_' . time() . '.' . $extension;
        $filepath = $upload_dir . $filename;

        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            // Obter duração do vídeo usando FFmpeg (se disponível)
            $duracao = $this->getVideoDuration($filepath);
            
            return [
                'success' => true, 
                'filename' => $filename,
                'duracao' => $duracao,
                'tamanho' => $file['size']
            ];
        }

        return ['success' => false, 'message' => 'Erro ao fazer upload do vídeo'];
    }

    // Upload de material
    public function uploadMaterial($file) {
        $upload_dir = __DIR__ . '/../uploads/lessons/materials/';
        $allowed_types = [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-powerpoint',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'text/plain',
            'application/zip',
            'application/x-rar-compressed'
        ];
        $max_size = 50 * 1024 * 1024; // 50MB

        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        if (!in_array($file['type'], $allowed_types)) {
            return ['success' => false, 'message' => 'Tipo de arquivo de material não permitido'];
        }

        if ($file['size'] > $max_size) {
            return ['success' => false, 'message' => 'Arquivo de material muito grande (máximo 50MB)'];
        }

        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'material_' . uniqid() . '_' . time() . '.' . $extension;
        $filepath = $upload_dir . $filename;

        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            return [
                'success' => true, 
                'filename' => $filename,
                'tipo' => $this->getFileType($file['type']),
                'tamanho' => $file['size']
            ];
        }

        return ['success' => false, 'message' => 'Erro ao fazer upload do material'];
    }

    // Adicionar material à aula
    public function addMaterial($aula_id, $material_data) {
        $query = "INSERT INTO " . $this->materiais_table . " 
                  SET aula_id=:aula_id, nome_arquivo=:nome_arquivo, nome_original=:nome_original,
                      caminho_arquivo=:caminho_arquivo, tipo_arquivo=:tipo_arquivo,
                      tamanho_arquivo=:tamanho_arquivo";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':aula_id', $aula_id);
        $stmt->bindParam(':nome_arquivo', $material_data['filename']);
        $stmt->bindParam(':nome_original', $material_data['original_name']);
        $stmt->bindParam(':caminho_arquivo', $material_data['filepath']);
        $stmt->bindParam(':tipo_arquivo', $material_data['type']);
        $stmt->bindParam(':tamanho_arquivo', $material_data['size']);
        
        return $stmt->execute();
    }

    // Listar materiais da aula
    public function getMaterials($aula_id) {
        $query = "SELECT * FROM " . $this->materiais_table . " 
                  WHERE aula_id = :aula_id AND ativo = 1 
                  ORDER BY data_upload DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':aula_id', $aula_id);
        $stmt->execute();
        
        return $stmt;
    }

    // Remover material
    public function removeMaterial($material_id) {
        $query = "UPDATE " . $this->materiais_table . " 
                  SET ativo = 0 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $material_id);
        
        return $stmt->execute();
    }

    // Registrar progresso do aluno
    public function updateProgress($aluno_id, $aula_id, $progresso_data) {
        $query = "INSERT INTO " . $this->progresso_table . " 
                  (aluno_id, aula_id, status, progresso_percentual, tempo_assistido, data_inicio, data_conclusao)
                  VALUES (:aluno_id, :aula_id, :status, :progresso_percentual, :tempo_assistido, :data_inicio, :data_conclusao)
                  ON DUPLICATE KEY UPDATE
                  status = VALUES(status),
                  progresso_percentual = VALUES(progresso_percentual),
                  tempo_assistido = VALUES(tempo_assistido),
                  data_conclusao = VALUES(data_conclusao),
                  data_atualizacao = CURRENT_TIMESTAMP";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':aluno_id', $aluno_id);
        $stmt->bindParam(':aula_id', $aula_id);
        $stmt->bindParam(':status', $progresso_data['status']);
        $stmt->bindParam(':progresso_percentual', $progresso_data['progresso_percentual']);
        $stmt->bindParam(':tempo_assistido', $progresso_data['tempo_assistido']);
        $stmt->bindParam(':data_inicio', $progresso_data['data_inicio']);
        $stmt->bindParam(':data_conclusao', $progresso_data['data_conclusao']);
        
        return $stmt->execute();
    }

    // Obter progresso do aluno na aula
    public function getStudentProgress($aluno_id, $aula_id) {
        $query = "SELECT * FROM " . $this->progresso_table . " 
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

    // Incrementar visualizações
    public function incrementViews() {
        $query = "UPDATE " . $this->table_name . " 
                  SET visualizacoes = visualizacoes + 1 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        
        return $stmt->execute();
    }

    // Obter duração do vídeo (requer FFmpeg)
    private function getVideoDuration($filepath) {
        if (function_exists('shell_exec') && !empty(shell_exec('which ffprobe'))) {
            $command = "ffprobe -v quiet -show_entries format=duration -of csv=p=0 " . escapeshellarg($filepath);
            $duration = shell_exec($command);
            return (int) $duration;
        }
        return null;
    }

    // Obter tipo de arquivo
    private function getFileType($mime_type) {
        $types = [
            'application/pdf' => 'PDF',
            'application/msword' => 'DOC',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'DOCX',
            'application/vnd.ms-powerpoint' => 'PPT',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation' => 'PPTX',
            'text/plain' => 'TXT',
            'application/zip' => 'ZIP',
            'application/x-rar-compressed' => 'RAR'
        ];
        
        return $types[$mime_type] ?? 'OUTRO';
    }

    // Deletar arquivo
    public function deleteFile($filepath) {
        if (file_exists($filepath)) {
            return unlink($filepath);
        }
        return true;
    }

    // Obter próxima ordem para aula
    public function getNextOrder($curso_id) {
        $query = "SELECT MAX(ordem) as max_ordem FROM " . $this->table_name . " 
                  WHERE curso_id = :curso_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':curso_id', $curso_id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return ($row['max_ordem'] ?? 0) + 1;
    }

    // Estatísticas da aula
    public function getStats($aula_id) {
        $query = "SELECT 
                    COUNT(DISTINCT ap.aluno_id) as total_alunos,
                    COUNT(CASE WHEN ap.status = 'concluida' THEN 1 END) as concluidas,
                    AVG(ap.progresso_percentual) as progresso_medio,
                    SUM(ap.tempo_assistido) as tempo_total
                  FROM " . $this->progresso_table . " ap
                  WHERE ap.aula_id = :aula_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':aula_id', $aula_id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
