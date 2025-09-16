-- Sistema de Certificados
-- Adiciona tabelas para sistema completo de certificados

-- Tabela de certificados
CREATE TABLE IF NOT EXISTS certificados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    aluno_id INT NOT NULL,
    curso_id INT NOT NULL,
    matricula_id INT DEFAULT NULL,
    numero_certificado VARCHAR(50) NOT NULL UNIQUE,
    template_id INT DEFAULT 1,
    data_emissao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_validade DATE NOT NULL,
    status ENUM('emitido', 'pendente', 'revogado') DEFAULT 'emitido',
    nota_final DECIMAL(5,2) DEFAULT NULL,
    carga_horaria INT NOT NULL,
    observacoes TEXT DEFAULT NULL,
    arquivo_pdf VARCHAR(255) DEFAULT NULL,
    hash_validacao VARCHAR(64) NOT NULL,
    ativo BOOLEAN DEFAULT TRUE,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (aluno_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (curso_id) REFERENCES cursos(id) ON DELETE CASCADE,
    FOREIGN KEY (matricula_id) REFERENCES matriculas(id) ON DELETE SET NULL,
    INDEX idx_aluno_id (aluno_id),
    INDEX idx_curso_id (curso_id),
    INDEX idx_numero_certificado (numero_certificado),
    INDEX idx_hash_validacao (hash_validacao),
    INDEX idx_status (status),
    INDEX idx_data_emissao (data_emissao)
);

-- Tabela de templates de certificado
CREATE TABLE IF NOT EXISTS certificado_templates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    template_html LONGTEXT NOT NULL,
    template_css LONGTEXT,
    ativo BOOLEAN DEFAULT TRUE,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_ativo (ativo)
);

-- Tabela de validações de certificado
CREATE TABLE IF NOT EXISTS certificado_validacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    certificado_id INT NOT NULL,
    ip_address VARCHAR(45) DEFAULT NULL,
    user_agent TEXT DEFAULT NULL,
    data_validacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (certificado_id) REFERENCES certificados(id) ON DELETE CASCADE,
    INDEX idx_certificado_id (certificado_id),
    INDEX idx_data_validacao (data_validacao)
);

-- Inserir template padrão
INSERT INTO certificado_templates (nome, descricao, template_html, template_css) VALUES
('Template Padrão', 'Template padrão para certificados', 
'<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Certificado de Conclusão</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 0; 
            padding: 20px; 
            background: #f8f9fa;
        }
        .certificate { 
            border: 3px solid #667eea; 
            padding: 40px; 
            text-align: center; 
            background: white;
            max-width: 800px;
            margin: 0 auto;
        }
        .header { 
            color: #667eea; 
            font-size: 28px; 
            font-weight: bold; 
            margin-bottom: 20px; 
        }
        .subtitle { 
            color: #666; 
            font-size: 18px; 
            margin-bottom: 30px; 
        }
        .student-name { 
            font-size: 32px; 
            font-weight: bold; 
            color: #333; 
            margin: 20px 0; 
        }
        .course-info { 
            font-size: 20px; 
            color: #555; 
            margin: 20px 0; 
        }
        .details { 
            margin-top: 30px; 
            font-size: 16px; 
            color: #666; 
        }
        .footer { 
            margin-top: 40px; 
            font-size: 14px; 
            color: #999; 
        }
        .logo {
            margin-bottom: 20px;
        }
        .signature-area {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
        }
        .signature {
            text-align: center;
            width: 200px;
        }
        .signature-line {
            border-top: 1px solid #333;
            margin-top: 10px;
            padding-top: 5px;
        }
    </style>
</head>
<body>
    <div class="certificate">
        <div class="logo">
            <h1 style="color: #667eea; margin: 0;">Plataforma EAD</h1>
        </div>
        
        <div class="header">CERTIFICADO DE CONCLUSÃO</div>
        <div class="subtitle">Sistema de Ensino a Distância</div>
        
        <p>Certificamos que</p>
        <div class="student-name">{{STUDENT_NAME}}</div>
        <p>concluiu com êxito o curso</p>
        <div class="course-info"><strong>{{COURSE_TITLE}}</strong></div>
        <p>com carga horária de <strong>{{COURSE_HOURS}} horas</strong></p>
        
        <div class="details">
            <p><strong>Data de emissão:</strong> {{ISSUE_DATE}}</p>
            <p><strong>Válido até:</strong> {{VALID_UNTIL}}</p>
            <p><strong>Número do certificado:</strong> {{CERTIFICATE_NUMBER}}</p>
            <p><strong>Código de validação:</strong> {{VALIDATION_CODE}}</p>
        </div>
        
        <div class="signature-area">
            <div class="signature">
                <div class="signature-line">Coordenador Acadêmico</div>
            </div>
            <div class="signature">
                <div class="signature-line">Diretor</div>
            </div>
        </div>
        
        <div class="footer">
            <p>Este certificado é válido e pode ser verificado online em:</p>
            <p><strong>www.plataforma-ead.com/validar-certificado</strong></p>
            <p>Plataforma EAD - Sistema de Ensino a Distância</p>
        </div>
    </div>
</body>
</html>',
'/* Estilos adicionais para o template */');

-- Adicionar colunas de certificado na tabela de matrículas (se não existirem)
ALTER TABLE matriculas 
ADD COLUMN IF NOT EXISTS certificado_emitido BOOLEAN DEFAULT FALSE,
ADD COLUMN IF NOT EXISTS data_certificado TIMESTAMP NULL,
ADD COLUMN IF NOT EXISTS nota_final DECIMAL(5,2) DEFAULT NULL;

-- Criar diretório para certificados
-- Nota: O diretório será criado automaticamente pelo PHP quando necessário

-- Inserir certificado de exemplo (opcional)
-- INSERT INTO certificados (aluno_id, curso_id, numero_certificado, data_validade, carga_horaria, hash_validacao) VALUES
-- (2, 1, 'CERT2024120001', '2026-12-31', 40, 'exemplo_hash_123');

-- Adicionar índices para melhor performance
CREATE INDEX IF NOT EXISTS idx_certificados_aluno_curso ON certificados(aluno_id, curso_id);
CREATE INDEX IF NOT EXISTS idx_certificados_status_ativo ON certificados(status, ativo);
CREATE INDEX IF NOT EXISTS idx_certificados_data_emissao ON certificados(data_emissao);

-- Adicionar trigger para atualizar matrícula quando certificado for emitido
DELIMITER //
CREATE TRIGGER IF NOT EXISTS update_enrollment_certificate
AFTER INSERT ON certificados
FOR EACH ROW
BEGIN
    UPDATE matriculas 
    SET certificado_emitido = TRUE, 
        data_certificado = NEW.data_emissao,
        nota_final = NEW.nota_final
    WHERE id = NEW.matricula_id;
END//
DELIMITER ;

-- Adicionar trigger para atualizar matrícula quando certificado for revogado
DELIMITER //
CREATE TRIGGER IF NOT EXISTS revoke_enrollment_certificate
AFTER UPDATE ON certificados
FOR EACH ROW
BEGIN
    IF NEW.status = 'revogado' AND OLD.status != 'revogado' THEN
        UPDATE matriculas 
        SET certificado_emitido = FALSE
        WHERE id = NEW.matricula_id;
    END IF;
END//
DELIMITER ;
