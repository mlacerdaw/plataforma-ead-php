<?php
/**
 * Exemplo de uso da classe Report
 * 
 * Este arquivo demonstra como utilizar as funcionalidades
 * da classe Report para gerar diferentes tipos de relatórios
 */

require_once 'classes/Report.php';

// Inicializar a classe de relatórios
$report = new Report();

echo "<h1>Exemplos de Relatórios - Plataforma EAD</h1>";

// 1. Relatório de vendas por período
echo "<h2>1. Relatório de Vendas (Últimos 30 dias)</h2>";
$startDate = date('Y-m-d', strtotime('-30 days'));
$endDate = date('Y-m-d');
$salesReport = $report->getSalesReport($startDate, $endDate);

if ($salesReport) {
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>Data</th><th>Curso</th><th>Vendas</th><th>Preço</th><th>Receita Total</th></tr>";
    foreach ($salesReport as $sale) {
        echo "<tr>";
        echo "<td>" . $report->formatDate($sale['data_venda']) . "</td>";
        echo "<td>" . htmlspecialchars($sale['curso']) . "</td>";
        echo "<td>" . $sale['total_vendas'] . "</td>";
        echo "<td>" . $report->formatCurrency($sale['preco']) . "</td>";
        echo "<td>" . $report->formatCurrency($sale['receita_total']) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>Nenhum dado de vendas encontrado para o período.</p>";
}

// 2. Relatório de progresso dos alunos
echo "<h2>2. Relatório de Progresso dos Alunos</h2>";
$progressReport = $report->getProgressReport();

if ($progressReport) {
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>Aluno</th><th>Email</th><th>Curso</th><th>Aulas Concluídas</th><th>Progresso</th><th>Última Atividade</th></tr>";
    foreach ($progressReport as $progress) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($progress['aluno_nome']) . "</td>";
        echo "<td>" . htmlspecialchars($progress['aluno_email']) . "</td>";
        echo "<td>" . htmlspecialchars($progress['curso']) . "</td>";
        echo "<td>" . $progress['aulas_concluidas'] . " / " . $progress['total_aulas'] . "</td>";
        echo "<td>" . $report->formatPercentage($progress['progresso_percentual']) . "</td>";
        echo "<td>" . ($progress['ultima_atividade'] ? $report->formatDate($progress['ultima_atividade']) : 'N/A') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>Nenhum dado de progresso encontrado.</p>";
}

// 3. Relatório de usuários ativos
echo "<h2>3. Relatório de Usuários Ativos</h2>";
$activeUsers = $report->getActiveUsersReport();

if ($activeUsers) {
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>Nome</th><th>Email</th><th>Tipo</th><th>Data Cadastro</th><th>Cursos</th><th>Aulas Concluídas</th><th>Última Atividade</th></tr>";
    foreach ($activeUsers as $user) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($user['nome']) . "</td>";
        echo "<td>" . htmlspecialchars($user['email']) . "</td>";
        echo "<td>" . ucfirst($user['tipo']) . "</td>";
        echo "<td>" . $report->formatDate($user['data_cadastro']) . "</td>";
        echo "<td>" . $user['cursos_matriculados'] . "</td>";
        echo "<td>" . $user['aulas_concluidas'] . "</td>";
        echo "<td>" . ($user['ultima_atividade'] ? $report->formatDate($user['ultima_atividade']) : 'N/A') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>Nenhum usuário ativo encontrado.</p>";
}

// 4. Estatísticas gerais
echo "<h2>4. Estatísticas Gerais da Plataforma</h2>";
$stats = $report->getGeneralStats();

if ($stats) {
    echo "<div style='display: flex; justify-content: space-around; margin: 20px 0;'>";
    foreach ($stats as $key => $value) {
        $label = ucfirst(str_replace('_', ' ', $key));
        echo "<div style='text-align: center; padding: 15px; background: #f8f9fa; border-radius: 5px; margin: 5px;'>";
        echo "<div style='font-size: 24px; font-weight: bold; color: #007bff;'>" . number_format($value) . "</div>";
        echo "<div style='font-size: 14px; color: #666;'>" . $label . "</div>";
        echo "</div>";
    }
    echo "</div>";
}

// 5. Exemplo de exportação
echo "<h2>5. Exemplo de Exportação</h2>";
echo "<p>Para exportar relatórios, você pode usar os seguintes métodos:</p>";
echo "<ul>";
echo "<li><strong>exportToCSV()</strong> - Exporta dados para CSV</li>";
echo "<li><strong>generateHTMLReport()</strong> - Gera relatório em HTML</li>";
echo "<li><strong>saveReportToFile()</strong> - Salva relatório em arquivo</li>";
echo "</ul>";

// Exemplo de uso dos métodos de exportação
if ($stats) {
    // Salvar estatísticas em arquivo HTML
    $htmlReport = $report->generateHTMLReport($stats, 'Estatísticas da Plataforma', 'stats');
    $filepath = $report->saveReportToFile($stats, 'estatisticas_' . date('Y-m-d_H-i-s'), 'html');
    
    if ($filepath) {
        echo "<p>✅ Relatório salvo em: " . basename($filepath) . "</p>";
    }
}

echo "<hr>";
echo "<p><strong>Nota:</strong> Este é um arquivo de exemplo. Para usar em produção, implemente as verificações de segurança adequadas e controle de acesso.</p>";
?>
