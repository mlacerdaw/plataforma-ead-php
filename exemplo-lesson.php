<?php
// Exemplo de uso da classe Lesson
require_once 'config/database.php';
require_once 'classes/Lesson.php';

// Inicializar conexão com banco
$database = new Database();
$db = $database->getConnection();

// Criar instância da classe Lesson
$lesson = new Lesson($db);

// Exemplo 1: Criar uma nova aula
echo "<h2>Exemplo 1: Criando uma nova aula</h2>";

$lesson->curso_id = 1;
$lesson->titulo = "Introdução ao PHP - Aula 1";
$lesson->descricao = "Aprenda os conceitos básicos do PHP";
$lesson->ordem = 1;
$lesson->conteudo = "<h3>O que é PHP?</h3><p>PHP é uma linguagem de programação...</p>";
$lesson->tipo_aula = "video";
$lesson->status = "rascunho";

if($lesson->create()) {
    echo "Aula criada com sucesso!<br>";
} else {
    echo "Erro ao criar aula.<br>";
}

// Exemplo 2: Listar aulas de um curso
echo "<h2>Exemplo 2: Listando aulas do curso</h2>";

$stmt = $lesson->readByCourse(1);
while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "Aula: " . $row['titulo'] . " (Ordem: " . $row['ordem'] . ")<br>";
}

// Exemplo 3: Upload de vídeo
echo "<h2>Exemplo 3: Upload de vídeo</h2>";

if(isset($_FILES['video'])) {
    $result = $lesson->uploadVideo($_FILES['video']);
    if($result['success']) {
        echo "Vídeo enviado: " . $result['filename'] . "<br>";
        echo "Duração: " . ($result['duracao'] ?? 'N/A') . " segundos<br>";
        
        // Atualizar aula com dados do vídeo
        $lesson->id = 1; // ID da aula
        $lesson->video_arquivo = $result['filename'];
        $lesson->video_duracao = $result['duracao'];
        $lesson->update();
    } else {
        echo "Erro no upload: " . $result['message'] . "<br>";
    }
}

// Exemplo 4: Upload de material
echo "<h2>Exemplo 4: Upload de material</h2>";

if(isset($_FILES['material'])) {
    $result = $lesson->uploadMaterial($_FILES['material']);
    if($result['success']) {
        echo "Material enviado: " . $result['filename'] . "<br>";
        echo "Tipo: " . $result['tipo'] . "<br>";
        
        // Adicionar material à aula
        $material_data = [
            'filename' => $result['filename'],
            'original_name' => $_FILES['material']['name'],
            'filepath' => 'uploads/lessons/materials/' . $result['filename'],
            'type' => $result['tipo'],
            'size' => $result['tamanho']
        ];
        
        $lesson->addMaterial(1, $material_data);
    } else {
        echo "Erro no upload: " . $result['message'] . "<br>";
    }
}

// Exemplo 5: Reordenar aulas
echo "<h2>Exemplo 5: Reordenando aulas</h2>";

$aulas_ordem = [3, 1, 2]; // Nova ordem das aulas
if($lesson->reorder($aulas_ordem)) {
    echo "Aulas reordenadas com sucesso!<br>";
} else {
    echo "Erro ao reordenar aulas.<br>";
}

// Exemplo 6: Publicar aula
echo "<h2>Exemplo 6: Publicando aula</h2>";

$lesson->id = 1;
if($lesson->publish()) {
    echo "Aula publicada com sucesso!<br>";
} else {
    echo "Erro ao publicar aula.<br>";
}

// Exemplo 7: Registrar progresso do aluno
echo "<h2>Exemplo 7: Registrando progresso do aluno</h2>";

$progresso_data = [
    'status' => 'em_andamento',
    'progresso_percentual' => 50.0,
    'tempo_assistido' => 300, // 5 minutos
    'data_inicio' => date('Y-m-d H:i:s'),
    'data_conclusao' => null
];

if($lesson->updateProgress(1, 1, $progresso_data)) {
    echo "Progresso registrado com sucesso!<br>";
} else {
    echo "Erro ao registrar progresso.<br>";
}

// Exemplo 8: Obter estatísticas da aula
echo "<h2>Exemplo 8: Estatísticas da aula</h2>";

$stats = $lesson->getStats(1);
if($stats) {
    echo "Total de alunos: " . $stats['total_alunos'] . "<br>";
    echo "Aulas concluídas: " . $stats['concluidas'] . "<br>";
    echo "Progresso médio: " . round($stats['progresso_medio'], 2) . "%<br>";
    echo "Tempo total assistido: " . $stats['tempo_total'] . " segundos<br>";
}

?>

<!-- Formulário para teste de upload -->
<h2>Teste de Upload</h2>
<form method="post" enctype="multipart/form-data">
    <h3>Upload de Vídeo:</h3>
    <input type="file" name="video" accept="video/*"><br><br>
    
    <h3>Upload de Material:</h3>
    <input type="file" name="material" accept=".pdf,.doc,.docx,.ppt,.pptx,.txt,.zip,.rar"><br><br>
    
    <input type="submit" value="Enviar Arquivos">
</form>
