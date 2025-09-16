<?php
/**
 * SISTEMA DE ROTEAMENTO SIMPLIFICADO - PLATAFORMA EAD
 * Sistema simplificado sem URLs amigáveis - usa extensão .php diretamente
 */

class Router {
    private static $currentPath = '';
    
    /**
     * Inicializa o roteador
     */
    public static function init() {
        self::$currentPath = self::getCurrentPath();
    }
    
    /**
     * Obtém o caminho atual da URL
     */
    private static function getCurrentPath() {
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $path = rtrim($path, '/');
        return $path ?: '/';
    }
    
    /**
     * Resolve a rota atual - agora apenas verifica se o arquivo existe
     */
    public static function resolve() {
        // Se é a raiz, retornar index.php
        if (self::$currentPath === '/' || self::$currentPath === '') {
            return 'index.php';
        }
        
        // Verificar se o arquivo existe diretamente
        $file = ltrim(self::$currentPath, '/');
        
        // Se não tem extensão .php, adicionar
        if (!preg_match('/\.php$/', $file)) {
            $file .= '.php';
        }
        
        if (file_exists($file)) {
            return $file;
        }
        
        // Arquivo não encontrado
        return '404.php';
    }
    
    /**
     * Gera URL com extensão .php
     */
    public static function url($path, $params = []) {
        $url = $path;
        
        // Se não termina com .php e não é vazio, adicionar .php
        if ($path && !preg_match('/\.php$/', $path) && !preg_match('/^\/$/', $path)) {
            $url = rtrim($path, '/') . '.php';
        }
        
        // Adicionar parâmetros se existirem
        if (!empty($params)) {
            $url .= '?' . http_build_query($params);
        }
        
        return $url;
    }
    
    /**
     * Redireciona para uma URL
     */
    public static function redirect($path, $params = []) {
        $url = self::url($path, $params);
        header("Location: $url");
        exit;
    }
    
    /**
     * Verifica se é uma rota do admin
     */
    public static function isAdminRoute() {
        return strpos(self::$currentPath, '/admin') === 0;
    }
    
    /**
     * Verifica se é uma rota do aluno
     */
    public static function isStudentRoute() {
        return strpos(self::$currentPath, '/student') === 0;
    }
    
    /**
     * Obtém o caminho atual
     */
    public static function getCurrentPathValue() {
        return self::$currentPath;
    }
}

// Inicializar o roteador
Router::init();
?>