<?php
/**
 * HELPER DE URLs - PLATAFORMA EAD
 * Funções auxiliares para geração de URLs com extensão .php
 */

/**
 * Gera URL com extensão .php
 */
function url($path = '', $params = []) {
    // Detectar se estamos em ambiente CLI ou web
    if (php_sapi_name() === 'cli') {
        $base_url = 'http://localhost';
    } else {
        $scheme = isset($_SERVER['REQUEST_SCHEME']) ? $_SERVER['REQUEST_SCHEME'] : 'http';
        $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
        $script_name = isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '';
        $base_url = rtrim($scheme . '://' . $host . dirname($script_name), '/');
    }
    
    // Se o path não termina com .php e não é vazio, adicionar .php
    if ($path && !preg_match('/\.php$/', $path) && !preg_match('/^\/$/', $path)) {
        $path = rtrim($path, '/') . '.php';
    }
    
    $url = $base_url . $path;
    
    if (!empty($params)) {
        $url .= '?' . http_build_query($params);
    }
    
    return $url;
}

/**
 * Gera URL do admin
 */
function admin_url($page = '', $params = []) {
    if ($page) {
        // Se a página já tem extensão .php, usar como está
        if (strpos($page, '.php') !== false) {
            $path = "/admin/$page";
        } else {
            $path = "/admin/$page.php";
        }
    } else {
        $path = '/admin/dashboard.php';
    }
    return url($path, $params);
}

/**
 * Gera URL do aluno
 */
function student_url($page = '', $params = []) {
    if ($page) {
        // Se a página já tem extensão .php, usar como está
        if (strpos($page, '.php') !== false) {
            $path = "/student/$page";
        } else {
            $path = "/student/$page.php";
        }
    } else {
        $path = '/student/dashboard.php';
    }
    return url($path, $params);
}

/**
 * Gera URL de redirecionamento
 */
function redirect($path, $params = []) {
    $url = url($path, $params);
    header("Location: $url");
    exit;
}

/**
 * Gera URL de curso
 */
function course_url($course_id, $action = '') {
    if ($action === 'edit') {
        return admin_url("cursos.php", ['id' => $course_id, 'action' => 'edit']);
    }
    return admin_url("cursos.php", ['id' => $course_id]);
}

/**
 * Gera URL de aula
 */
function lesson_url($course_id, $lesson_id = null) {
    if ($lesson_id) {
        return student_url("aula.php", ['curso_id' => $course_id, 'aula_id' => $lesson_id]);
    }
    return admin_url("aulas.php", ['id' => $course_id]);
}

/**
 * Gera URL de quiz
 */
function quiz_url($quiz_id, $context = 'admin') {
    if ($context === 'student') {
        return student_url("quiz.php", ['id' => $quiz_id]);
    }
    return admin_url("quizzes.php", ['id' => $quiz_id]);
}

/**
 * Gera URL de turma
 */
function classroom_url($classroom_id, $action = '') {
    if ($action === 'edit') {
        return admin_url("turmas.php", ['id' => $classroom_id, 'action' => 'edit']);
    }
    return admin_url("turmas.php", ['id' => $classroom_id]);
}

/**
 * Gera URL de aluno
 */
function student_profile_url($student_id, $action = '') {
    if ($action === 'edit') {
        return admin_url("alunos.php", ['id' => $student_id, 'action' => 'edit']);
    }
    return admin_url("alunos.php", ['id' => $student_id]);
}

/**
 * Gera URL de perfil do usuário atual
 */
function profile_url() {
    if (isset($_SESSION['user_type'])) {
        if ($_SESSION['user_type'] === 'admin') {
            return admin_url('perfil.php');
        } else {
            return student_url('perfil.php');
        }
    }
    return url('/login.php');
}

/**
 * Gera URL de login
 */
function login_url() {
    return url('/login.php');
}

/**
 * Gera URL de logout
 */
function logout_url() {
    return url('/logout.php');
}

/**
 * Gera URL da página inicial
 */
function home_url() {
    return url('/index.php');
}
?>