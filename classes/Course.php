<?php
require_once __DIR__ . '/../config/database.php';

class Course {
    private $conn;
    private $table_name = "cursos";

    public $id;
    public $titulo;
    public $descricao;
    public $carga_horaria;
    public $preco;
    public $ativo;
    public $imagem;
    public $categoria_id;
    public $tags;
    public $conteudo_completo;
    public $requisitos;
    public $objetivos;
    public $nivel;
    public $duracao_estimada;
    public $certificado;
    public $visualizacoes;
    public $avaliacao_media;
    public $total_avaliacoes;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Criar curso
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET titulo=:titulo, descricao=:descricao, carga_horaria=:carga_horaria, 
                      preco=:preco, imagem=:imagem, categoria_id=:categoria_id, tags=:tags,
                      conteudo_completo=:conteudo_completo, requisitos=:requisitos, 
                      objetivos=:objetivos, nivel=:nivel, duracao_estimada=:duracao_estimada,
                      certificado=:certificado";
        
        $stmt = $this->conn->prepare($query);
        
        $this->titulo = htmlspecialchars(strip_tags($this->titulo));
        $this->descricao = htmlspecialchars(strip_tags($this->descricao));
        $this->carga_horaria = htmlspecialchars(strip_tags($this->carga_horaria));
        $this->preco = htmlspecialchars(strip_tags($this->preco));
        $this->imagem = $this->imagem ?? null;
        $this->categoria_id = $this->categoria_id ?? null;
        $this->tags = $this->tags ?? null;
        $this->conteudo_completo = $this->conteudo_completo ?? null;
        $this->requisitos = $this->requisitos ?? null;
        $this->objetivos = $this->objetivos ?? null;
        $this->nivel = $this->nivel ?? 'iniciante';
        $this->duracao_estimada = $this->duracao_estimada ?? null;
        $this->certificado = $this->certificado ?? true;
        
        $stmt->bindParam(':titulo', $this->titulo);
        $stmt->bindParam(':descricao', $this->descricao);
        $stmt->bindParam(':carga_horaria', $this->carga_horaria);
        $stmt->bindParam(':preco', $this->preco);
        $stmt->bindParam(':imagem', $this->imagem);
        $stmt->bindParam(':categoria_id', $this->categoria_id);
        $stmt->bindParam(':tags', $this->tags);
        $stmt->bindParam(':conteudo_completo', $this->conteudo_completo);
        $stmt->bindParam(':requisitos', $this->requisitos);
        $stmt->bindParam(':objetivos', $this->objetivos);
        $stmt->bindParam(':nivel', $this->nivel);
        $stmt->bindParam(':duracao_estimada', $this->duracao_estimada);
        $stmt->bindParam(':certificado', $this->certificado);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Listar todos os cursos
    public function read() {
        $query = "SELECT c.*, cat.nome as categoria_nome, cat.cor as categoria_cor, cat.icone as categoria_icone
                  FROM " . $this->table_name . " c
                  LEFT JOIN categorias cat ON c.categoria_id = cat.id
                  ORDER BY c.data_criacao DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt;
    }

    // Buscar curso por ID
    public function readOne() {
        $query = "SELECT c.*, cat.nome as categoria_nome, cat.cor as categoria_cor, cat.icone as categoria_icone
                  FROM " . $this->table_name . " c
                  LEFT JOIN categorias cat ON c.categoria_id = cat.id
                  WHERE c.id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->titulo = $row['titulo'];
            $this->descricao = $row['descricao'];
            $this->carga_horaria = $row['carga_horaria'];
            $this->preco = $row['preco'];
            $this->ativo = $row['ativo'];
            $this->imagem = $row['imagem'];
            $this->categoria_id = $row['categoria_id'];
            $this->tags = $row['tags'];
            $this->conteudo_completo = $row['conteudo_completo'];
            $this->requisitos = $row['requisitos'];
            $this->objetivos = $row['objetivos'];
            $this->nivel = $row['nivel'];
            $this->duracao_estimada = $row['duracao_estimada'];
            $this->certificado = $row['certificado'];
            $this->visualizacoes = $row['visualizacoes'];
            $this->avaliacao_media = $row['avaliacao_media'];
            $this->total_avaliacoes = $row['total_avaliacoes'];
            return true;
        }
        return false;
    }

    // Atualizar curso
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET titulo=:titulo, descricao=:descricao, carga_horaria=:carga_horaria, 
                      preco=:preco, ativo=:ativo, imagem=:imagem, categoria_id=:categoria_id,
                      tags=:tags, conteudo_completo=:conteudo_completo, requisitos=:requisitos,
                      objetivos=:objetivos, nivel=:nivel, duracao_estimada=:duracao_estimada,
                      certificado=:certificado
                  WHERE id=:id";
        
        $stmt = $this->conn->prepare($query);
        
        $this->titulo = htmlspecialchars(strip_tags($this->titulo));
        $this->descricao = htmlspecialchars(strip_tags($this->descricao));
        $this->carga_horaria = htmlspecialchars(strip_tags($this->carga_horaria));
        $this->preco = htmlspecialchars(strip_tags($this->preco));
        $this->imagem = $this->imagem ?? null;
        $this->categoria_id = $this->categoria_id ?? null;
        $this->tags = $this->tags ?? null;
        $this->conteudo_completo = $this->conteudo_completo ?? null;
        $this->requisitos = $this->requisitos ?? null;
        $this->objetivos = $this->objetivos ?? null;
        $this->nivel = $this->nivel ?? 'iniciante';
        $this->duracao_estimada = $this->duracao_estimada ?? null;
        $this->certificado = $this->certificado ?? true;
        
        $stmt->bindParam(':titulo', $this->titulo);
        $stmt->bindParam(':descricao', $this->descricao);
        $stmt->bindParam(':carga_horaria', $this->carga_horaria);
        $stmt->bindParam(':preco', $this->preco);
        $stmt->bindParam(':ativo', $this->ativo);
        $stmt->bindParam(':imagem', $this->imagem);
        $stmt->bindParam(':categoria_id', $this->categoria_id);
        $stmt->bindParam(':tags', $this->tags);
        $stmt->bindParam(':conteudo_completo', $this->conteudo_completo);
        $stmt->bindParam(':requisitos', $this->requisitos);
        $stmt->bindParam(':objetivos', $this->objetivos);
        $stmt->bindParam(':nivel', $this->nivel);
        $stmt->bindParam(':duracao_estimada', $this->duracao_estimada);
        $stmt->bindParam(':certificado', $this->certificado);
        $stmt->bindParam(':id', $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Deletar curso
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Listar categorias
    public function getCategorias() {
        $query = "SELECT * FROM categorias WHERE ativo = 1 ORDER BY nome";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Listar tags
    public function getTags() {
        $query = "SELECT * FROM tags WHERE ativo = 1 ORDER BY nome";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Buscar cursos por categoria
    public function getByCategoria($categoria_id) {
        $query = "SELECT c.*, cat.nome as categoria_nome, cat.cor as categoria_cor, cat.icone as categoria_icone
                  FROM " . $this->table_name . " c
                  LEFT JOIN categorias cat ON c.categoria_id = cat.id
                  WHERE c.categoria_id = :categoria_id AND c.ativo = 1
                  ORDER BY c.data_criacao DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':categoria_id', $categoria_id);
        $stmt->execute();
        return $stmt;
    }

    // Buscar cursos por tag
    public function getByTag($tag) {
        $query = "SELECT c.*, cat.nome as categoria_nome, cat.cor as categoria_cor, cat.icone as categoria_icone
                  FROM " . $this->table_name . " c
                  LEFT JOIN categorias cat ON c.categoria_id = cat.id
                  WHERE c.tags LIKE :tag AND c.ativo = 1
                  ORDER BY c.data_criacao DESC";
        
        $stmt = $this->conn->prepare($query);
        $tag_param = "%$tag%";
        $stmt->bindParam(':tag', $tag_param);
        $stmt->execute();
        return $stmt;
    }

    // Incrementar visualizações
    public function incrementVisualizacoes() {
        $query = "UPDATE " . $this->table_name . " SET visualizacoes = visualizacoes + 1 WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        return $stmt->execute();
    }

    // Registrar visualização do usuário
    public function registrarVisualizacao($usuario_id) {
        $query = "INSERT INTO curso_visualizacoes (curso_id, usuario_id) VALUES (:curso_id, :usuario_id)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':curso_id', $this->id);
        $stmt->bindParam(':usuario_id', $usuario_id);
        return $stmt->execute();
    }

    // Upload de imagem
    public function uploadImagem($file) {
        $upload_dir = __DIR__ . '/../uploads/courses/';
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $max_size = 5 * 1024 * 1024; // 5MB

        if (!in_array($file['type'], $allowed_types)) {
            return ['success' => false, 'message' => 'Tipo de arquivo não permitido'];
        }

        if ($file['size'] > $max_size) {
            return ['success' => false, 'message' => 'Arquivo muito grande (máximo 5MB)'];
        }

        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '_' . time() . '.' . $extension;
        $filepath = $upload_dir . $filename;

        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            return ['success' => true, 'filename' => $filename];
        }

        return ['success' => false, 'message' => 'Erro ao fazer upload'];
    }

    // Deletar imagem
    public function deleteImagem($filename) {
        $filepath = __DIR__ . '/../uploads/courses/' . $filename;
        if (file_exists($filepath)) {
            return unlink($filepath);
        }
        return true;
    }
}
?>
