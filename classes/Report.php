<?php

/**
 * Classe Report - Sistema de Relatórios da Plataforma EAD
 * 
 * Funcionalidades:
 * - Relatórios de vendas
 * - Relatórios de progresso
 * - Relatórios de usuários
 * - Exportação em PDF/Excel
 * 
 * @author Micael
 * @version 1.0.0
 * @since 2024
 */

require_once __DIR__ . '/../config/database.php';

class Report {
    private $pdo;
    
    public function __construct() {
        $this->pdo = Database::getConnection();
    }
    
    /**
     * Relatórios de Vendas
     */
    
    /**
     * Relatório de vendas por período
     */
    public function getSalesReport($startDate, $endDate) {
        try {
            $sql = "SELECT 
                        DATE(m.data_matricula) as data_venda,
                        COUNT(*) as total_vendas,
                        c.titulo as curso,
                        c.preco,
                        SUM(c.preco) as receita_total
                    FROM matriculas m
                    INNER JOIN cursos c ON m.curso_id = c.id
                    WHERE DATE(m.data_matricula) BETWEEN :start_date AND :end_date
                    GROUP BY DATE(m.data_matricula), c.id
                    ORDER BY data_venda DESC";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':start_date', $startDate);
            $stmt->bindParam(':end_date', $endDate);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erro ao gerar relatório de vendas: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Relatório de cursos mais vendidos
     */
    public function getTopSellingCourses($limit = 10) {
        try {
            $sql = "SELECT 
                        c.id,
                        c.titulo,
                        c.preco,
                        COUNT(m.id) as total_vendas,
                        SUM(c.preco) as receita_total,
                        AVG(c.preco) as preco_medio
                    FROM cursos c
                    LEFT JOIN matriculas m ON c.id = m.curso_id
                    WHERE m.status = 'ativa'
                    GROUP BY c.id
                    ORDER BY total_vendas DESC
                    LIMIT :limit";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erro ao gerar relatório de cursos mais vendidos: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Relatório de receita por mês
     */
    public function getMonthlyRevenue($year = null) {
        try {
            $year = $year ?: date('Y');
            
            $sql = "SELECT 
                        MONTH(m.data_matricula) as mes,
                        MONTHNAME(m.data_matricula) as nome_mes,
                        COUNT(*) as total_vendas,
                        SUM(c.preco) as receita_total
                    FROM matriculas m
                    INNER JOIN cursos c ON m.curso_id = c.id
                    WHERE YEAR(m.data_matricula) = :year
                    AND m.status = 'ativa'
                    GROUP BY MONTH(m.data_matricula)
                    ORDER BY mes";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':year', $year);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erro ao gerar relatório de receita mensal: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Relatórios de Progresso
     */
    
    /**
     * Relatório de progresso geral dos alunos
     */
    public function getProgressReport($courseId = null) {
        try {
            $whereClause = $courseId ? "WHERE c.id = :course_id" : "";
            $params = $courseId ? [':course_id' => $courseId] : [];
            
            $sql = "SELECT 
                        u.id as aluno_id,
                        u.nome as aluno_nome,
                        u.email as aluno_email,
                        c.titulo as curso,
                        COUNT(DISTINCT a.id) as total_aulas,
                        COUNT(DISTINCT pa.aula_id) as aulas_concluidas,
                        ROUND((COUNT(DISTINCT pa.aula_id) / COUNT(DISTINCT a.id)) * 100, 2) as progresso_percentual,
                        MAX(pa.data_conclusao) as ultima_atividade
                    FROM usuarios u
                    INNER JOIN matriculas m ON u.id = m.usuario_id
                    INNER JOIN cursos c ON m.curso_id = c.id
                    LEFT JOIN aulas a ON c.id = a.curso_id AND a.status = 'publicado'
                    LEFT JOIN progresso_aulas pa ON u.id = pa.usuario_id AND a.id = pa.aula_id
                    $whereClause
                    GROUP BY u.id, c.id
                    ORDER BY progresso_percentual DESC";
            
            $stmt = $this->pdo->prepare($sql);
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erro ao gerar relatório de progresso: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Relatório de tempo de estudo por aluno
     */
    public function getStudyTimeReport($userId = null, $startDate = null, $endDate = null) {
        try {
            $whereConditions = [];
            $params = [];
            
            if ($userId) {
                $whereConditions[] = "pa.usuario_id = :user_id";
                $params[':user_id'] = $userId;
            }
            
            if ($startDate) {
                $whereConditions[] = "DATE(pa.data_conclusao) >= :start_date";
                $params[':start_date'] = $startDate;
            }
            
            if ($endDate) {
                $whereConditions[] = "DATE(pa.data_conclusao) <= :end_date";
                $params[':end_date'] = $endDate;
            }
            
            $whereClause = !empty($whereConditions) ? "WHERE " . implode(" AND ", $whereConditions) : "";
            
            $sql = "SELECT 
                        u.nome as aluno_nome,
                        c.titulo as curso,
                        COUNT(pa.aula_id) as aulas_concluidas,
                        SUM(a.duracao_minutos) as tempo_total_minutos,
                        ROUND(SUM(a.duracao_minutos) / 60, 2) as tempo_total_horas,
                        DATE(pa.data_conclusao) as data_estudo
                    FROM progresso_aulas pa
                    INNER JOIN usuarios u ON pa.usuario_id = u.id
                    INNER JOIN aulas a ON pa.aula_id = a.id
                    INNER JOIN cursos c ON a.curso_id = c.id
                    $whereClause
                    GROUP BY u.id, c.id, DATE(pa.data_conclusao)
                    ORDER BY data_estudo DESC, tempo_total_horas DESC";
            
            $stmt = $this->pdo->prepare($sql);
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erro ao gerar relatório de tempo de estudo: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Relatório de conclusão de cursos
     */
    public function getCourseCompletionReport() {
        try {
            $sql = "SELECT 
                        c.id,
                        c.titulo as curso,
                        COUNT(DISTINCT m.usuario_id) as total_matriculados,
                        COUNT(DISTINCT CASE 
                            WHEN (SELECT COUNT(*) FROM aulas a2 WHERE a2.curso_id = c.id AND a2.status = 'publicado') = 
                                 (SELECT COUNT(*) FROM progresso_aulas pa2 
                                  INNER JOIN aulas a3 ON pa2.aula_id = a3.id 
                                  WHERE a3.curso_id = c.id AND pa2.usuario_id = m.usuario_id)
                            THEN m.usuario_id 
                        END) as concluidos,
                        ROUND((COUNT(DISTINCT CASE 
                            WHEN (SELECT COUNT(*) FROM aulas a2 WHERE a2.curso_id = c.id AND a2.status = 'publicado') = 
                                 (SELECT COUNT(*) FROM progresso_aulas pa2 
                                  INNER JOIN aulas a3 ON pa2.aula_id = a3.id 
                                  WHERE a3.curso_id = c.id AND pa2.usuario_id = m.usuario_id)
                            THEN m.usuario_id 
                        END) / COUNT(DISTINCT m.usuario_id)) * 100, 2) as taxa_conclusao
                    FROM cursos c
                    LEFT JOIN matriculas m ON c.id = m.curso_id AND m.status = 'ativa'
                    GROUP BY c.id
                    ORDER BY taxa_conclusao DESC";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erro ao gerar relatório de conclusão de cursos: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Relatórios de Usuários
     */
    
    /**
     * Relatório de usuários ativos
     */
    public function getActiveUsersReport($startDate = null, $endDate = null) {
        try {
            $whereConditions = ["u.ativo = 1"];
            $params = [];
            
            if ($startDate) {
                $whereConditions[] = "DATE(u.data_cadastro) >= :start_date";
                $params[':start_date'] = $startDate;
            }
            
            if ($endDate) {
                $whereConditions[] = "DATE(u.data_cadastro) <= :end_date";
                $params[':end_date'] = $endDate;
            }
            
            $whereClause = "WHERE " . implode(" AND ", $whereConditions);
            
            $sql = "SELECT 
                        u.id,
                        u.nome,
                        u.email,
                        u.tipo,
                        u.data_cadastro,
                        COUNT(DISTINCT m.curso_id) as cursos_matriculados,
                        COUNT(DISTINCT pa.aula_id) as aulas_concluidas,
                        MAX(pa.data_conclusao) as ultima_atividade
                    FROM usuarios u
                    LEFT JOIN matriculas m ON u.id = m.usuario_id AND m.status = 'ativa'
                    LEFT JOIN progresso_aulas pa ON u.id = pa.usuario_id
                    $whereClause
                    GROUP BY u.id
                    ORDER BY ultima_atividade DESC";
            
            $stmt = $this->pdo->prepare($sql);
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erro ao gerar relatório de usuários ativos: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Relatório de novos usuários por período
     */
    public function getNewUsersReport($startDate, $endDate) {
        try {
            $sql = "SELECT 
                        DATE(data_cadastro) as data_cadastro,
                        COUNT(*) as total_usuarios,
                        SUM(CASE WHEN tipo = 'aluno' THEN 1 ELSE 0 END) as alunos,
                        SUM(CASE WHEN tipo = 'admin' THEN 1 ELSE 0 END) as admins
                    FROM usuarios
                    WHERE DATE(data_cadastro) BETWEEN :start_date AND :end_date
                    GROUP BY DATE(data_cadastro)
                    ORDER BY data_cadastro DESC";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':start_date', $startDate);
            $stmt->bindParam(':end_date', $endDate);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erro ao gerar relatório de novos usuários: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Relatório de engajamento dos usuários
     */
    public function getUserEngagementReport() {
        try {
            $sql = "SELECT 
                        u.id,
                        u.nome,
                        u.email,
                        u.data_cadastro,
                        COUNT(DISTINCT m.curso_id) as cursos_matriculados,
                        COUNT(DISTINCT pa.aula_id) as aulas_concluidas,
                        COUNT(DISTINCT DATE(pa.data_conclusao)) as dias_ativos,
                        DATEDIFF(CURDATE(), u.data_cadastro) as dias_cadastrado,
                        ROUND((COUNT(DISTINCT pa.aula_id) / COUNT(DISTINCT m.curso_id)) * 100, 2) as taxa_engajamento
                    FROM usuarios u
                    LEFT JOIN matriculas m ON u.id = m.usuario_id AND m.status = 'ativa'
                    LEFT JOIN progresso_aulas pa ON u.id = pa.usuario_id
                    WHERE u.tipo = 'aluno'
                    GROUP BY u.id
                    HAVING cursos_matriculados > 0
                    ORDER BY taxa_engajamento DESC";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erro ao gerar relatório de engajamento: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Relatórios Gerais
     */
    
    /**
     * Dashboard de estatísticas gerais
     */
    public function getGeneralStats() {
        try {
            $stats = [];
            
            // Total de usuários
            $sql = "SELECT COUNT(*) as total FROM usuarios WHERE ativo = 1";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            $stats['total_usuarios'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
            
            // Total de cursos
            $sql = "SELECT COUNT(*) as total FROM cursos WHERE ativo = 1";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            $stats['total_cursos'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
            
            // Total de matrículas ativas
            $sql = "SELECT COUNT(*) as total FROM matriculas WHERE status = 'ativa'";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            $stats['total_matriculas'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
            
            // Receita total
            $sql = "SELECT SUM(c.preco) as total FROM matriculas m 
                    INNER JOIN cursos c ON m.curso_id = c.id 
                    WHERE m.status = 'ativa'";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            $stats['receita_total'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?: 0;
            
            // Usuários ativos hoje
            $sql = "SELECT COUNT(DISTINCT usuario_id) as total FROM progresso_aulas 
                    WHERE DATE(data_conclusao) = CURDATE()";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            $stats['usuarios_ativos_hoje'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
            
            return $stats;
        } catch (PDOException $e) {
            error_log("Erro ao gerar estatísticas gerais: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Exportação de Relatórios
     */
    
    /**
     * Exportar relatório para CSV
     */
    public function exportToCSV($data, $filename, $headers = null) {
        try {
            if (empty($data)) {
                return false;
            }
            
            $output = fopen('php://temp', 'w');
            
            // Adicionar headers se fornecidos
            if ($headers) {
                fputcsv($output, $headers);
            } else {
                // Usar as chaves do primeiro item como headers
                fputcsv($output, array_keys($data[0]));
            }
            
            // Adicionar dados
            foreach ($data as $row) {
                fputcsv($output, $row);
            }
            
            rewind($output);
            $csv = stream_get_contents($output);
            fclose($output);
            
            // Definir headers para download
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="' . $filename . '.csv"');
            header('Pragma: no-cache');
            header('Expires: 0');
            
            echo $csv;
            return true;
        } catch (Exception $e) {
            error_log("Erro ao exportar CSV: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Gerar relatório em HTML para conversão em PDF
     */
    public function generateHTMLReport($data, $title, $type = 'general') {
        $html = '<!DOCTYPE html>
        <html lang="pt-BR">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>' . htmlspecialchars($title) . '</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                .header { text-align: center; margin-bottom: 30px; }
                .header h1 { color: #333; margin-bottom: 10px; }
                .header p { color: #666; }
                table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                th { background-color: #f2f2f2; font-weight: bold; }
                .footer { text-align: center; margin-top: 30px; color: #666; font-size: 12px; }
                .stats { display: flex; justify-content: space-around; margin: 20px 0; }
                .stat-item { text-align: center; padding: 15px; background: #f8f9fa; border-radius: 5px; }
                .stat-value { font-size: 24px; font-weight: bold; color: #007bff; }
                .stat-label { font-size: 14px; color: #666; }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>' . htmlspecialchars($title) . '</h1>
                <p>Relatório gerado em ' . date('d/m/Y H:i:s') . '</p>
            </div>';
        
        if ($type === 'stats' && is_array($data)) {
            $html .= '<div class="stats">';
            foreach ($data as $key => $value) {
                $label = ucfirst(str_replace('_', ' ', $key));
                $html .= '<div class="stat-item">
                    <div class="stat-value">' . number_format($value) . '</div>
                    <div class="stat-label">' . $label . '</div>
                </div>';
            }
            $html .= '</div>';
        } else if (is_array($data) && !empty($data)) {
            $html .= '<table>
                <thead>
                    <tr>';
            foreach (array_keys($data[0]) as $header) {
                $html .= '<th>' . htmlspecialchars(ucfirst(str_replace('_', ' ', $header))) . '</th>';
            }
            $html .= '</tr>
                </thead>
                <tbody>';
            
            foreach ($data as $row) {
                $html .= '<tr>';
                foreach ($row as $cell) {
                    $html .= '<td>' . htmlspecialchars($cell) . '</td>';
                }
                $html .= '</tr>';
            }
            
            $html .= '</tbody>
            </table>';
        }
        
        $html .= '<div class="footer">
            <p>Plataforma EAD - Relatório gerado automaticamente</p>
        </div>
        </body>
        </html>';
        
        return $html;
    }
    
    /**
     * Salvar relatório em arquivo
     */
    public function saveReportToFile($data, $filename, $format = 'html') {
        try {
            $directory = __DIR__ . '/../reports/';
            if (!is_dir($directory)) {
                mkdir($directory, 0755, true);
            }
            
            $filepath = $directory . $filename . '.' . $format;
            
            if ($format === 'html') {
                $content = $this->generateHTMLReport($data, 'Relatório', 'general');
            } else if ($format === 'json') {
                $content = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            } else {
                return false;
            }
            
            file_put_contents($filepath, $content);
            return $filepath;
        } catch (Exception $e) {
            error_log("Erro ao salvar relatório: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Métodos auxiliares
     */
    
    /**
     * Validar datas
     */
    private function validateDate($date, $format = 'Y-m-d') {
        $d = DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) === $date;
    }
    
    /**
     * Formatar moeda
     */
    public function formatCurrency($value) {
        return 'R$ ' . number_format($value, 2, ',', '.');
    }
    
    /**
     * Formatar percentual
     */
    public function formatPercentage($value) {
        return number_format($value, 2) . '%';
    }
    
    /**
     * Formatar data
     */
    public function formatDate($date, $format = 'd/m/Y') {
        return date($format, strtotime($date));
    }
}

?>
