<?php
require_once __DIR__ . '/../config/database.php';

class Certificate {
    private $conn;
    private $certificates_table = "certificados";
    private $courses_table = "cursos";
    private $users_table = "usuarios";
    private $enrollments_table = "matriculas";
    private $templates_table = "certificado_templates";

    public $id;
    public $aluno_id;
    public $curso_id;
    public $matricula_id;
    public $numero_certificado;
    public $template_id;
    public $data_emissao;
    public $data_validade;
    public $status;
    public $nota_final;
    public $carga_horaria;
    public $observacoes;
    public $arquivo_pdf;
    public $hash_validacao;
    public $ativo;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Gerar certificado
    public function generate($aluno_id, $curso_id, $matricula_id = null) {
        // Verificar se o curso foi concluído
        if (!$this->isCourseCompleted($aluno_id, $curso_id)) {
            return ['success' => false, 'message' => 'Curso não foi concluído'];
        }

        // Verificar se já existe certificado
        if ($this->certificateExists($aluno_id, $curso_id)) {
            return ['success' => false, 'message' => 'Certificado já foi emitido'];
        }

        // Gerar número único do certificado
        $numero_certificado = $this->generateCertificateNumber();

        // Obter dados do curso e aluno
        $course_data = $this->getCourseData($curso_id);
        $student_data = $this->getStudentData($aluno_id);
        $enrollment_data = $this->getEnrollmentData($aluno_id, $curso_id);

        if (!$course_data || !$student_data) {
            return ['success' => false, 'message' => 'Dados não encontrados'];
        }

        // Gerar hash de validação
        $hash_validacao = $this->generateValidationHash($aluno_id, $curso_id, $numero_certificado);

        // Salvar certificado no banco
        $query = "INSERT INTO " . $this->certificates_table . " 
                  SET aluno_id=:aluno_id, curso_id=:curso_id, matricula_id=:matricula_id,
                      numero_certificado=:numero_certificado, template_id=:template_id,
                      data_emissao=:data_emissao, data_validade=:data_validade,
                      status=:status, nota_final=:nota_final, carga_horaria=:carga_horaria,
                      observacoes=:observacoes, hash_validacao=:hash_validacao, ativo=:ativo";
        
        $stmt = $this->conn->prepare($query);
        
        $this->aluno_id = $aluno_id;
        $this->curso_id = $curso_id;
        $this->matricula_id = $matricula_id;
        $this->numero_certificado = $numero_certificado;
        $this->template_id = 1; // Template padrão
        $this->data_emissao = date('Y-m-d H:i:s');
        $this->data_validade = date('Y-m-d', strtotime('+2 years')); // Válido por 2 anos
        $this->status = 'emitido';
        $this->nota_final = $enrollment_data['nota_final'] ?? null;
        $this->carga_horaria = $course_data['carga_horaria'];
        $this->observacoes = null;
        $this->hash_validacao = $hash_validacao;
        $this->ativo = true;
        
        $stmt->bindParam(':aluno_id', $this->aluno_id);
        $stmt->bindParam(':curso_id', $this->curso_id);
        $stmt->bindParam(':matricula_id', $this->matricula_id);
        $stmt->bindParam(':numero_certificado', $this->numero_certificado);
        $stmt->bindParam(':template_id', $this->template_id);
        $stmt->bindParam(':data_emissao', $this->data_emissao);
        $stmt->bindParam(':data_validade', $this->data_validade);
        $stmt->bindParam(':status', $this->status);
        $stmt->bindParam(':nota_final', $this->nota_final);
        $stmt->bindParam(':carga_horaria', $this->carga_horaria);
        $stmt->bindParam(':observacoes', $this->observacoes);
        $stmt->bindParam(':hash_validacao', $this->hash_validacao);
        $stmt->bindParam(':ativo', $this->ativo);
        
        if($stmt->execute()) {
            $certificate_id = $this->conn->lastInsertId();
            
            // Gerar PDF do certificado
            $pdf_path = $this->generatePDF($certificate_id, $student_data, $course_data, $enrollment_data);
            
            if ($pdf_path) {
                // Atualizar caminho do arquivo PDF
                $this->updatePDFPath($certificate_id, $pdf_path);
                
                return [
                    'success' => true, 
                    'message' => 'Certificado gerado com sucesso',
                    'certificate_id' => $certificate_id,
                    'numero_certificado' => $numero_certificado,
                    'pdf_path' => $pdf_path
                ];
            } else {
                return ['success' => false, 'message' => 'Erro ao gerar PDF do certificado'];
            }
        }
        
        return ['success' => false, 'message' => 'Erro ao salvar certificado'];
    }

    // Verificar se curso foi concluído
    private function isCourseCompleted($aluno_id, $curso_id) {
        $query = "SELECT 
                    COUNT(a.id) as total_aulas,
                    COUNT(ap.id) as aulas_concluidas
                  FROM " . $this->courses_table . " c
                  LEFT JOIN aulas a ON c.id = a.curso_id AND a.ativo = 1
                  LEFT JOIN aula_progresso ap ON a.id = ap.aula_id 
                      AND ap.aluno_id = :aluno_id 
                      AND ap.status = 'concluida'
                  WHERE c.id = :curso_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':aluno_id', $aluno_id);
        $stmt->bindParam(':curso_id', $curso_id);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total_aulas'] > 0 && $result['aulas_concluidas'] >= $result['total_aulas'];
    }

    // Verificar se certificado já existe
    private function certificateExists($aluno_id, $curso_id) {
        $query = "SELECT id FROM " . $this->certificates_table . " 
                  WHERE aluno_id = :aluno_id AND curso_id = :curso_id AND ativo = 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':aluno_id', $aluno_id);
        $stmt->bindParam(':curso_id', $curso_id);
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }

    // Gerar número único do certificado
    private function generateCertificateNumber() {
        $prefix = 'CERT';
        $year = date('Y');
        $month = date('m');
        
        // Obter último número do mês
        $query = "SELECT numero_certificado FROM " . $this->certificates_table . " 
                  WHERE numero_certificado LIKE :pattern 
                  ORDER BY id DESC LIMIT 1";
        
        $pattern = $prefix . $year . $month . '%';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':pattern', $pattern);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $last_number = $stmt->fetch(PDO::FETCH_ASSOC)['numero_certificado'];
            $sequence = intval(substr($last_number, -4)) + 1;
        } else {
            $sequence = 1;
        }
        
        return $prefix . $year . $month . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    // Gerar hash de validação
    private function generateValidationHash($aluno_id, $curso_id, $numero_certificado) {
        $data = $aluno_id . $curso_id . $numero_certificado . date('Y-m-d');
        return hash('sha256', $data);
    }

    // Obter dados do curso
    private function getCourseData($curso_id) {
        $query = "SELECT * FROM " . $this->courses_table . " WHERE id = :curso_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':curso_id', $curso_id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Obter dados do aluno
    private function getStudentData($aluno_id) {
        $query = "SELECT * FROM " . $this->users_table . " WHERE id = :aluno_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':aluno_id', $aluno_id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Obter dados da matrícula
    private function getEnrollmentData($aluno_id, $curso_id) {
        $query = "SELECT * FROM " . $this->enrollments_table . " 
                  WHERE aluno_id = :aluno_id AND curso_id = :curso_id 
                  AND ativo = 1 ORDER BY data_matricula DESC LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':aluno_id', $aluno_id);
        $stmt->bindParam(':curso_id', $curso_id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Gerar PDF do certificado
    private function generatePDF($certificate_id, $student_data, $course_data, $enrollment_data) {
        // Usar TCPDF ou similar para gerar PDF
        // Por enquanto, retornar um caminho simulado
        $filename = 'certificado_' . $certificate_id . '_' . time() . '.pdf';
        $filepath = __DIR__ . '/../uploads/certificates/' . $filename;
        
        // Criar diretório se não existir
        $dir = dirname($filepath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        
        // Simular geração de PDF (implementar com TCPDF)
        $this->createPDFContent($filepath, $student_data, $course_data, $enrollment_data);
        
        return $filename;
    }

    // Criar conteúdo do PDF (simulado)
    private function createPDFContent($filepath, $student_data, $course_data, $enrollment_data) {
        $html = $this->getCertificateHTML($student_data, $course_data, $enrollment_data);
        
        // Salvar HTML como exemplo (em produção, usar TCPDF)
        file_put_contents($filepath, $html);
    }

    // Obter HTML do certificado
    private function getCertificateHTML($student_data, $course_data, $enrollment_data) {
        $data_emissao = date('d/m/Y');
        $data_validade = date('d/m/Y', strtotime('+2 years'));
        
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <title>Certificado de Conclusão</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 0; padding: 20px; }
                .certificate { border: 3px solid #667eea; padding: 40px; text-align: center; }
                .header { color: #667eea; font-size: 24px; font-weight: bold; margin-bottom: 20px; }
                .subtitle { color: #666; font-size: 16px; margin-bottom: 30px; }
                .student-name { font-size: 28px; font-weight: bold; color: #333; margin: 20px 0; }
                .course-info { font-size: 18px; color: #555; margin: 20px 0; }
                .details { margin-top: 30px; font-size: 14px; color: #666; }
                .footer { margin-top: 40px; font-size: 12px; color: #999; }
            </style>
        </head>
        <body>
            <div class='certificate'>
                <div class='header'>CERTIFICADO DE CONCLUSÃO</div>
                <div class='subtitle'>Plataforma EAD</div>
                
                <p>Certificamos que</p>
                <div class='student-name'>{$student_data['nome']}</div>
                <p>concluiu com êxito o curso</p>
                <div class='course-info'><strong>{$course_data['titulo']}</strong></div>
                <p>com carga horária de <strong>{$course_data['carga_horaria']} horas</strong></p>
                
                <div class='details'>
                    <p>Data de emissão: {$data_emissao}</p>
                    <p>Válido até: {$data_validade}</p>
                    <p>Número do certificado: {$this->numero_certificado}</p>
                </div>
                
                <div class='footer'>
                    <p>Este certificado é válido e pode ser verificado online</p>
                    <p>Plataforma EAD - Sistema de Ensino a Distância</p>
                </div>
            </div>
        </body>
        </html>";
    }

    // Atualizar caminho do PDF
    private function updatePDFPath($certificate_id, $pdf_path) {
        $query = "UPDATE " . $this->certificates_table . " 
                  SET arquivo_pdf = :arquivo_pdf WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':arquivo_pdf', $pdf_path);
        $stmt->bindParam(':id', $certificate_id);
        
        return $stmt->execute();
    }

    // Listar certificados do aluno
    public function getStudentCertificates($aluno_id) {
        $query = "SELECT c.*, cur.titulo as curso_titulo, cur.descricao as curso_descricao,
                         cur.imagem as curso_imagem, u.nome as aluno_nome
                  FROM " . $this->certificates_table . " c
                  LEFT JOIN " . $this->courses_table . " cur ON c.curso_id = cur.id
                  LEFT JOIN " . $this->users_table . " u ON c.aluno_id = u.id
                  WHERE c.aluno_id = :aluno_id AND c.ativo = 1
                  ORDER BY c.data_emissao DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':aluno_id', $aluno_id);
        $stmt->execute();
        
        return $stmt;
    }

    // Buscar certificado por ID
    public function readOne() {
        $query = "SELECT c.*, cur.titulo as curso_titulo, cur.descricao as curso_descricao,
                         u.nome as aluno_nome, u.email as aluno_email
                  FROM " . $this->certificates_table . " c
                  LEFT JOIN " . $this->courses_table . " cur ON c.curso_id = cur.id
                  LEFT JOIN " . $this->users_table . " u ON c.aluno_id = u.id
                  WHERE c.id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->aluno_id = $row['aluno_id'];
            $this->curso_id = $row['curso_id'];
            $this->matricula_id = $row['matricula_id'];
            $this->numero_certificado = $row['numero_certificado'];
            $this->template_id = $row['template_id'];
            $this->data_emissao = $row['data_emissao'];
            $this->data_validade = $row['data_validade'];
            $this->status = $row['status'];
            $this->nota_final = $row['nota_final'];
            $this->carga_horaria = $row['carga_horaria'];
            $this->observacoes = $row['observacoes'];
            $this->arquivo_pdf = $row['arquivo_pdf'];
            $this->hash_validacao = $row['hash_validacao'];
            $this->ativo = $row['ativo'];
            return true;
        }
        return false;
    }

    // Validar certificado
    public function validate($numero_certificado, $hash_validacao) {
        $query = "SELECT c.*, cur.titulo as curso_titulo, u.nome as aluno_nome
                  FROM " . $this->certificates_table . " c
                  LEFT JOIN " . $this->courses_table . " cur ON c.curso_id = cur.id
                  LEFT JOIN " . $this->users_table . " u ON c.aluno_id = u.id
                  WHERE c.numero_certificado = :numero_certificado 
                  AND c.hash_validacao = :hash_validacao 
                  AND c.ativo = 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':numero_certificado', $numero_certificado);
        $stmt->bindParam(':hash_validacao', $hash_validacao);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        return false;
    }

    // Obter estatísticas de certificados
    public function getStats() {
        $query = "SELECT 
                    COUNT(*) as total_certificados,
                    COUNT(CASE WHEN data_emissao >= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN 1 END) as certificados_mes,
                    COUNT(CASE WHEN status = 'emitido' THEN 1 END) as certificados_emitidos,
                    COUNT(CASE WHEN data_validade < NOW() THEN 1 END) as certificados_vencidos
                  FROM " . $this->certificates_table . " 
                  WHERE ativo = 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Download do certificado
    public function download($certificate_id) {
        $this->id = $certificate_id;
        if ($this->readOne()) {
            $filepath = __DIR__ . '/../uploads/certificates/' . $this->arquivo_pdf;
            
            if (file_exists($filepath)) {
                header('Content-Type: application/pdf');
                header('Content-Disposition: attachment; filename="certificado_' . $this->numero_certificado . '.pdf"');
                header('Content-Length: ' . filesize($filepath));
                readfile($filepath);
                exit;
            }
        }
        
        return false;
    }

    // Revogar certificado
    public function revoke($certificate_id, $motivo = null) {
        $query = "UPDATE " . $this->certificates_table . " 
                  SET status = 'revogado', observacoes = :motivo 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':motivo', $motivo);
        $stmt->bindParam(':id', $certificate_id);
        
        return $stmt->execute();
    }

    // Listar todos os certificados (admin)
    public function readAll($filters = []) {
        $where_conditions = ["c.ativo = 1"];
        $params = [];
        
        if (isset($filters['status'])) {
            $where_conditions[] = "c.status = :status";
            $params[':status'] = $filters['status'];
        }
        
        if (isset($filters['curso_id'])) {
            $where_conditions[] = "c.curso_id = :curso_id";
            $params[':curso_id'] = $filters['curso_id'];
        }
        
        if (isset($filters['data_inicio'])) {
            $where_conditions[] = "c.data_emissao >= :data_inicio";
            $params[':data_inicio'] = $filters['data_inicio'];
        }
        
        if (isset($filters['data_fim'])) {
            $where_conditions[] = "c.data_emissao <= :data_fim";
            $params[':data_fim'] = $filters['data_fim'];
        }
        
        $where_clause = implode(' AND ', $where_conditions);
        
        $query = "SELECT c.*, cur.titulo as curso_titulo, u.nome as aluno_nome, u.email as aluno_email
                  FROM " . $this->certificates_table . " c
                  LEFT JOIN " . $this->courses_table . " cur ON c.curso_id = cur.id
                  LEFT JOIN " . $this->users_table . " u ON c.aluno_id = u.id
                  WHERE " . $where_clause . "
                  ORDER BY c.data_emissao DESC";
        
        $stmt = $this->conn->prepare($query);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        
        return $stmt;
    }
}
?>
