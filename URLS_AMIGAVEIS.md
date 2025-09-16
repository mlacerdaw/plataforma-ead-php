# 🌐 URLs AMIGÁVEIS - PLATAFORMA EAD

## 📋 **Sistema Implementado**

A plataforma agora possui URLs amigáveis sem a extensão `.php`, tornando a navegação mais profissional e amigável.

## 🔗 **URLs Disponíveis**

### **🏠 Páginas Públicas**
- `/` - Página inicial
- `/home` - Página inicial (alternativa)
- `/login` - Login
- `/logout` - Logout
- `/404` - Página de erro 404

### **👨‍💼 Admin**
- `/admin` - Dashboard do admin
- `/admin/dashboard` - Dashboard do admin
- `/admin/cursos` - Gerenciar cursos
- `/admin/cursos/{id}` - Ver curso específico
- `/admin/cursos/{id}/editar` - Editar curso
- `/admin/aulas` - Gerenciar aulas
- `/admin/aulas/{id}` - Ver aula específica
- `/admin/aulas/{id}/editar` - Editar aula
- `/admin/quizzes` - Gerenciar quizzes
- `/admin/quizzes/{id}` - Ver quiz específico
- `/admin/quizzes/{id}/editar` - Editar quiz
- `/admin/turmas` - Gerenciar turmas
- `/admin/turmas/{id}` - Ver turma específica
- `/admin/turmas/{id}/editar` - Editar turma
- `/admin/alunos` - Gerenciar alunos
- `/admin/alunos/{id}` - Ver aluno específico
- `/admin/alunos/{id}/editar` - Editar aluno
- `/admin/relatorios` - Relatórios
- `/admin/bi` - Dashboard BI
- `/admin/agendamento` - Agendamento de relatórios
- `/admin/perfil` - Perfil do admin

### **👨‍🎓 Aluno**
- `/aluno` - Dashboard do aluno
- `/aluno/dashboard` - Dashboard do aluno
- `/aluno/meus-cursos` - Meus cursos
- `/aluno/cursos` - Cursos disponíveis
- `/aluno/cursos/{id}` - Ver curso específico
- `/aluno/cursos/{id}/aula/{aula_id}` - Ver aula específica
- `/aluno/matriculas` - Minhas matrículas
- `/aluno/progresso` - Meu progresso
- `/aluno/certificados` - Meus certificados
- `/aluno/notificacoes` - Notificações
- `/aluno/quiz/{id}` - Fazer quiz
- `/aluno/perfil` - Perfil do aluno

## 🛠️ **Funções Helper Disponíveis**

### **URLs Básicas**
```php
url('/')                    // Página inicial
url('/admin')               // Dashboard admin
url('/aluno')               // Dashboard aluno
url('/login')               // Login
url('/logout')              // Logout
```

### **URLs do Admin**
```php
admin_url()                 // Dashboard admin
admin_url('cursos')         // Lista de cursos
admin_url('cursos/123')     // Curso específico
admin_url('aulas')          // Lista de aulas
admin_url('quizzes')        // Lista de quizzes
admin_url('turmas')         // Lista de turmas
admin_url('alunos')         // Lista de alunos
admin_url('relatorios')     // Relatórios
admin_url('bi')             // Dashboard BI
admin_url('perfil')         // Perfil admin
```

### **URLs do Aluno**
```php
student_url()               // Dashboard aluno
student_url('meus-cursos')  // Meus cursos
student_url('cursos')       // Cursos disponíveis
student_url('cursos/123')   // Curso específico
student_url('matriculas')   // Matrículas
student_url('progresso')    // Progresso
student_url('certificados') // Certificados
student_url('notificacoes') // Notificações
student_url('perfil')       // Perfil aluno
```

### **URLs Específicas**
```php
course_url(123)             // URL do curso
course_url(123, 'edit')     // Editar curso
lesson_url(123, 456)        // URL da aula
quiz_url(123, 'student')    // Quiz do aluno
classroom_url(123)          // URL da turma
student_profile_url(123)    // Perfil do aluno
```

### **URLs de Ação**
```php
profile_url()               // Perfil do usuário atual
dashboard_url()             // Dashboard do usuário atual
logout_url()                // Logout
login_url()                 // Login
home_url()                  // Página inicial
```

### **URLs com Parâmetros**
```php
filter_url('/admin/cursos', ['status' => 'ativo'])
pagination_url(2)           // Página 2
sort_url('nome', 'asc')     // Ordenar por nome
search_url('php')           // Buscar por "php"
export_url('pdf')           // Exportar PDF
```

## 📝 **Exemplos de Uso**

### **Em Links HTML**
```html
<a href="<?php echo admin_url('cursos'); ?>">Cursos</a>
<a href="<?php echo student_url('meus-cursos'); ?>">Meus Cursos</a>
<a href="<?php echo course_url(123); ?>">Ver Curso</a>
```

### **Em Redirecionamentos**
```php
// Redirecionar após login
redirect(dashboard_url());

// Redirecionar para curso
redirect(course_url($course_id));

// Redirecionar com parâmetros
redirect('/admin/cursos', ['success' => '1']);
```

### **Em Formulários**
```html
<form action="<?php echo admin_url('cursos'); ?>" method="POST">
    <!-- campos do formulário -->
</form>
```

### **Em JavaScript**
```javascript
// Redirecionar via JavaScript
window.location.href = '<?php echo student_url('cursos'); ?>';

// AJAX com URL amigável
fetch('<?php echo admin_url('cursos'); ?>')
    .then(response => response.json())
    .then(data => console.log(data));
```

## 🔄 **Redirecionamentos Automáticos**

O sistema inclui redirecionamentos automáticos das URLs antigas para as novas:

- `admin/dashboard.php` → `/admin`
- `admin/cursos.php` → `/admin/cursos`
- `student/dashboard.php` → `/aluno`
- `student/meus-cursos.php` → `/aluno/meus-cursos`

## ⚡ **Benefícios**

- ✅ **URLs mais limpas** e profissionais
- ✅ **Melhor SEO** para a plataforma
- ✅ **Navegação mais intuitiva** para usuários
- ✅ **URLs memoráveis** e fáceis de compartilhar
- ✅ **Compatibilidade** com URLs antigas
- ✅ **Sistema flexível** para futuras expansões

## 🚀 **Como Usar**

1. **Inclua o helper** em suas páginas:
```php
require_once 'includes/url_helper.php';
```

2. **Use as funções** para gerar URLs:
```php
echo admin_url('cursos'); // /admin/cursos
echo student_url('perfil'); // /aluno/perfil
```

3. **Configure o .htaccess** no servidor (já incluído)

4. **Teste as URLs** para garantir funcionamento

Agora sua plataforma EAD tem URLs profissionais e amigáveis! 🎉
