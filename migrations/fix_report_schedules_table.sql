-- Fix: Add missing report_schedules table
-- This table is required for the agendamento-relatorios.php functionality

USE u795522601_portalead;

-- Tabela para agendamento de relatórios
CREATE TABLE IF NOT EXISTS report_schedules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    report_type ENUM('enrollments', 'students', 'courses', 'progress', 'revenue') NOT NULL,
    frequency ENUM('daily', 'weekly', 'monthly') NOT NULL,
    time TIME NOT NULL,
    email VARCHAR(255) NOT NULL,
    filters JSON,
    active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabela para logs de execução de relatórios (também pode estar faltando)
CREATE TABLE IF NOT EXISTS report_execution_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    schedule_id INT NOT NULL,
    executed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('success', 'error') NOT NULL,
    message TEXT,
    file_path VARCHAR(500),
    FOREIGN KEY (schedule_id) REFERENCES report_schedules(id) ON DELETE CASCADE
);

-- Verificar se as tabelas foram criadas
SHOW TABLES LIKE 'report_%';
