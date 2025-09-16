<?php
// Funções de Exportação para Relatórios BI

require_once __DIR__ . '/../config/database.php';

class ReportExporter {
    private $db;
    
    public function __construct($database) {
        $this->db = $database->getConnection();
    }
    
    /**
     * Exportar dados para CSV
     */
    public function exportToCSV($data, $filename, $headers = null) {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '.csv"');
        
        $output = fopen('php://output', 'w');
        
        // BOM para UTF-8
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        if (!empty($data)) {
            // Cabeçalho
            if ($headers) {
                fputcsv($output, $headers);
            } else {
                fputcsv($output, array_keys($data[0]));
            }
            
            // Dados
            foreach ($data as $row) {
                fputcsv($output, $row);
            }
        }
        
        fclose($output);
        exit;
    }
    
    /**
     * Exportar dados para Excel (HTML format)
     */
    public function exportToExcel($data, $filename, $title = 'Relatório') {
        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '.xls"');
        
        echo '<html>';
        echo '<head>';
        echo '<meta charset="UTF-8">';
        echo '<style>';
        echo 'table { border-collapse: collapse; width: 100%; }';
        echo 'th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }';
        echo 'th { background-color: #f2f2f2; font-weight: bold; }';
        echo 'tr:nth-child(even) { background-color: #f9f9f9; }';
        echo '</style>';
        echo '</head>';
        echo '<body>';
        
        echo '<h2>' . htmlspecialchars($title) . '</h2>';
        echo '<p>Gerado em: ' . date('d/m/Y H:i:s') . '</p>';
        
        if (!empty($data)) {
            echo '<table>';
            
            // Cabeçalho
            echo '<tr>';
            foreach (array_keys($data[0]) as $header) {
                echo '<th>' . htmlspecialchars(ucfirst(str_replace('_', ' ', $header))) . '</th>';
            }
            echo '</tr>';
            
            // Dados
            foreach ($data as $row) {
                echo '<tr>';
                foreach ($row as $key => $value) {
                    $formatted_value = $this->formatValue($key, $value);
                    echo '<td>' . htmlspecialchars($formatted_value) . '</td>';
                }
                echo '</tr>';
            }
            
            echo '</table>';
        } else {
            echo '<p>Nenhum dado encontrado.</p>';
        }
        
        echo '</body>';
        echo '</html>';
        exit;
    }
    
    /**
     * Exportar dados para PDF (HTML to PDF)
     */
    public function exportToPDF($data, $filename, $title = 'Relatório') {
        // Para uma implementação completa, seria necessário uma biblioteca como TCPDF ou mPDF
        // Aqui vamos gerar um HTML otimizado para impressão
        
        header('Content-Type: text/html; charset=utf-8');
        
        echo '<!DOCTYPE html>';
        echo '<html lang="pt-BR">';
        echo '<head>';
        echo '<meta charset="UTF-8">';
        echo '<title>' . htmlspecialchars($title) . '</title>';
        echo '<style>';
        echo '@media print { body { margin: 0; } }';
        echo 'body { font-family: Arial, sans-serif; margin: 20px; }';
        echo 'h1 { color: #333; border-bottom: 2px solid #667eea; padding-bottom: 10px; }';
        echo 'h2 { color: #666; margin-top: 30px; }';
        echo 'table { border-collapse: collapse; width: 100%; margin-top: 20px; }';
        echo 'th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }';
        echo 'th { background-color: #f8f9fa; font-weight: bold; color: #495057; }';
        echo 'tr:nth-child(even) { background-color: #f9f9f9; }';
        echo '.summary { background: #e9ecef; padding: 15px; border-radius: 5px; margin: 20px 0; }';
        echo '.summary-item { display: inline-block; margin-right: 30px; }';
        echo '.summary-value { font-size: 1.2em; font-weight: bold; color: #667eea; }';
        echo '.summary-label { font-size: 0.9em; color: #6c757d; }';
        echo '</style>';
        echo '</head>';
        echo '<body>';
        
        echo '<h1>' . htmlspecialchars($title) . '</h1>';
        echo '<p>Gerado em: ' . date('d/m/Y H:i:s') . '</p>';
        
        if (!empty($data)) {
            // Resumo
            echo '<div class="summary">';
            echo '<div class="summary-item">';
            echo '<div class="summary-value">' . count($data) . '</div>';
            echo '<div class="summary-label">Total de Registros</div>';
            echo '</div>';
            echo '</div>';
            
            echo '<table>';
            
            // Cabeçalho
            echo '<tr>';
            foreach (array_keys($data[0]) as $header) {
                echo '<th>' . htmlspecialchars(ucfirst(str_replace('_', ' ', $header))) . '</th>';
            }
            echo '</tr>';
            
            // Dados
            foreach ($data as $row) {
                echo '<tr>';
                foreach ($row as $key => $value) {
                    $formatted_value = $this->formatValue($key, $value);
                    echo '<td>' . htmlspecialchars($formatted_value) . '</td>';
                }
                echo '</tr>';
            }
            
            echo '</table>';
        } else {
            echo '<p>Nenhum dado encontrado.</p>';
        }
        
        echo '<script>';
        echo 'window.onload = function() { window.print(); }';
        echo '</script>';
        
        echo '</body>';
        echo '</html>';
        exit;
    }
    
    /**
     * Formatar valor baseado no tipo de campo
     */
    private function formatValue($key, $value) {
        if (in_array($key, ['preco', 'receita_total', 'receita_gerada'])) {
            return 'R$ ' . number_format($value, 2, ',', '.');
        }
        
        if (in_array($key, ['data_matricula', 'data_conclusao', 'data_criacao', 'ultima_atividade'])) {
            return $value ? date('d/m/Y H:i', strtotime($value)) : '-';
        }
        
        if (in_array($key, ['percentual_conclusao'])) {
            return $value . '%';
        }
        
        if (in_array($key, ['status', 'status_progresso'])) {
            return ucfirst($value);
        }
        
        return $value;
    }
    
    /**
     * Gerar relatório completo com gráficos (para PDF)
     */
    public function generateFullReport($report_type, $start_date, $end_date, $filters = []) {
        $data = $this->getReportData($report_type, $start_date, $end_date, $filters);
        $metrics = $this->getReportMetrics($report_type, $start_date, $end_date, $filters);
        
        $title = $this->getReportTitle($report_type);
        $filename = 'relatorio_' . $report_type . '_' . date('Y-m-d');
        
        return [
            'data' => $data,
            'metrics' => $metrics,
            'title' => $title,
            'filename' => $filename
        ];
    }
    
    /**
     * Buscar dados do relatório
     */
    private function getReportData($report_type, $start_date, $end_date, $filters) {
        $sql = $this->getReportSQL($report_type);
        $params = [$start_date, $end_date];
        
        // Adicionar filtros
        if (!empty($filters['course_id'])) {
            $sql .= " AND c.id = ?";
            $params[] = $filters['course_id'];
        }
        if (!empty($filters['student_id'])) {
            $sql .= " AND u.id = ?";
            $params[] = $filters['student_id'];
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * SQL para cada tipo de relatório
     */
    private function getReportSQL($report_type) {
        switch ($report_type) {
            case 'enrollments':
                return "
                    SELECT 
                        m.id,
                        u.nome as aluno,
                        u.email,
                        c.titulo as curso,
                        t.nome as turma,
                        m.status,
                        m.data_matricula,
                        m.data_conclusao,
                        c.preco
                    FROM matriculas m
                    JOIN usuarios u ON m.aluno_id = u.id
                    JOIN turmas t ON m.turma_id = t.id
                    JOIN cursos c ON t.curso_id = c.id
                    WHERE m.data_matricula BETWEEN ? AND ?
                ";
            case 'students':
                return "
                    SELECT 
                        u.id,
                        u.nome,
                        u.email,
                        u.data_criacao,
                        COUNT(DISTINCT m.turma_id) as total_turmas,
                        COUNT(DISTINCT CASE WHEN m.status = 'concluida' THEN m.turma_id END) as turmas_concluidas,
                        COUNT(DISTINCT pa.aula_id) as aulas_concluidas,
                        MAX(pa.data_conclusao) as ultima_atividade
                    FROM usuarios u
                    LEFT JOIN matriculas m ON u.id = m.aluno_id
                    LEFT JOIN progresso_aulas pa ON u.id = pa.aluno_id
                    WHERE u.tipo = 'aluno' AND u.ativo = 1
                    AND u.data_criacao BETWEEN ? AND ?
                    GROUP BY u.id
                ";
            case 'courses':
                return "
                    SELECT 
                        c.id,
                        c.titulo,
                        c.preco,
                        c.carga_horaria,
                        c.data_criacao,
                        COUNT(DISTINCT t.id) as total_turmas,
                        COUNT(DISTINCT m.id) as total_matriculas,
                        COUNT(DISTINCT CASE WHEN m.status = 'concluida' THEN m.id END) as conclusoes,
                        COUNT(DISTINCT a.id) as total_aulas,
                        ROUND((COUNT(DISTINCT CASE WHEN m.status = 'concluida' THEN m.id END) / COUNT(DISTINCT m.id)) * 100, 2) as taxa_conclusao,
                        (c.preco * COUNT(DISTINCT m.id)) as receita_gerada
                    FROM cursos c
                    LEFT JOIN turmas t ON c.id = t.curso_id AND t.ativo = 1
                    LEFT JOIN matriculas m ON t.id = m.turma_id
                    LEFT JOIN aulas a ON c.id = a.curso_id AND a.ativo = 1
                    WHERE c.ativo = 1
                    AND c.data_criacao BETWEEN ? AND ?
                    GROUP BY c.id
                ";
            case 'progress':
                return "
                    SELECT 
                        u.nome as aluno,
                        c.titulo as curso,
                        t.nome as turma,
                        COUNT(a.id) as total_aulas,
                        COUNT(pa.aula_id) as aulas_concluidas,
                        ROUND((COUNT(pa.aula_id) / COUNT(a.id)) * 100, 2) as percentual_conclusao,
                        CASE 
                            WHEN COUNT(pa.aula_id) = COUNT(a.id) THEN 'Concluído'
                            WHEN COUNT(pa.aula_id) = 0 THEN 'Não iniciado'
                            ELSE 'Em andamento'
                        END as status_progresso,
                        MAX(pa.data_conclusao) as ultima_atividade
                    FROM usuarios u
                    JOIN matriculas m ON u.id = m.aluno_id
                    JOIN turmas t ON m.turma_id = t.id
                    JOIN cursos c ON t.curso_id = c.id
                    LEFT JOIN aulas a ON c.id = a.curso_id AND a.ativo = 1
                    LEFT JOIN progresso_aulas pa ON a.id = pa.aula_id AND pa.aluno_id = u.id AND pa.concluida = 1
                    WHERE u.tipo = 'aluno' AND u.ativo = 1
                    AND m.data_matricula BETWEEN ? AND ?
                    GROUP BY u.id, c.id
                ";
            case 'revenue':
                return "
                    SELECT 
                        DATE_FORMAT(m.data_matricula, '%Y-%m') as periodo,
                        COUNT(m.id) as total_matriculas,
                        SUM(c.preco) as receita_total,
                        AVG(c.preco) as ticket_medio,
                        COUNT(DISTINCT c.id) as cursos_vendidos,
                        COUNT(DISTINCT u.id) as alunos_unicos
                    FROM matriculas m
                    JOIN turmas t ON m.turma_id = t.id
                    JOIN cursos c ON t.curso_id = c.id
                    JOIN usuarios u ON m.aluno_id = u.id
                    WHERE m.data_matricula BETWEEN ? AND ?
                    GROUP BY DATE_FORMAT(m.data_matricula, '%Y-%m')
                ";
        }
    }
    
    /**
     * Buscar métricas do relatório
     */
    private function getReportMetrics($report_type, $start_date, $end_date, $filters) {
        $data = $this->getReportData($report_type, $start_date, $end_date, $filters);
        
        $metrics = [
            'total_records' => count($data),
            'period' => $start_date . ' a ' . $end_date
        ];
        
        if ($report_type === 'revenue') {
            $metrics['total_revenue'] = array_sum(array_column($data, 'receita_total'));
            $metrics['avg_ticket'] = array_sum(array_column($data, 'ticket_medio')) / count($data);
        }
        
        return $metrics;
    }
    
    /**
     * Título do relatório
     */
    private function getReportTitle($report_type) {
        $titles = [
            'enrollments' => 'Relatório de Matrículas',
            'students' => 'Relatório de Alunos',
            'courses' => 'Relatório de Cursos',
            'progress' => 'Relatório de Progresso',
            'revenue' => 'Relatório de Receita'
        ];
        
        return $titles[$report_type] ?? 'Relatório';
    }
}
?>
