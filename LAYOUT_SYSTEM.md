# Sistema de Layout Centralizado - Plataforma EAD

## 🚀 Visão Geral

Este sistema de layout centralizado foi criado para resolver os problemas de inconsistência e duplicação de código nas páginas da plataforma EAD. Ele funciona de forma similar ao React, onde você tem componentes reutilizáveis e um layout consistente.

## ✨ Características

- **Layout Consistente**: Todas as páginas usam o mesmo layout base
- **Menu Automático**: Sidebar com links corretos baseados no tipo de usuário
- **Sistema de URLs**: Links sempre corretos usando o sistema de URLs amigáveis
- **Breadcrumbs**: Navegação hierárquica automática
- **Notificações**: Sistema centralizado de notificações
- **Responsivo**: Layout adaptável para mobile e desktop
- **Tema Moderno**: Design moderno com tema claro/escuro
- **Fácil de Usar**: API simples e intuitiva

## 📁 Estrutura de Arquivos

```
includes/
├── layout.php          # Sistema principal de layout
├── url_helper.php      # Helper de URLs (já existente)
└── router.php          # Router (já existente)

templates/
├── header.php          # Cabeçalho HTML
├── footer.php          # Rodapé HTML
├── admin_sidebar.php   # Sidebar do admin (não usado diretamente)
└── student_sidebar.php # Sidebar do aluno (não usado diretamente)

assets/css/
└── modern-theme.css    # CSS atualizado com novos estilos
```

## 🛠️ Como Usar

### 1. Configuração Básica

```php
<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../includes/layout.php';

// Verificar permissões
requireAdmin(); // ou requireLogin() para alunos

// Configurar layout
Layout::setTitle('Título da Página');
Layout::setCurrentPage('nome-da-pagina');
Layout::setUserType('admin'); // ou 'student'
?>
```

### 2. Adicionar Breadcrumbs

```php
Layout::addBreadcrumb('Início', url('/'));
Layout::addBreadcrumb('Cursos', admin_url('cursos'));
Layout::addBreadcrumb('Novo Curso', null); // Página atual
```

### 3. Adicionar CSS e JS

```php
// CSS externo
Layout::addCSS('https://cdn.example.com/style.css');

// JS externo
Layout::addJS('https://cdn.example.com/script.js');

// JS inline
Layout::addInlineJS('console.log("Hello World!");');
```

### 4. Adicionar Notificações

```php
Layout::addNotification('success', 'Sucesso', 'Operação realizada com sucesso!');
Layout::addNotification('info', 'Informação', 'Nova funcionalidade disponível');
Layout::addNotification('warning', 'Atenção', 'Verifique os dados inseridos');
Layout::addNotification('danger', 'Erro', 'Ocorreu um erro inesperado');
```

### 5. Criar Conteúdo

```php
// Usar ob_start() para capturar o HTML
ob_start();
?>
<div class="card">
    <div class="card-body">
        <h5>Meu Conteúdo</h5>
        <p>Conteúdo da página aqui...</p>
    </div>
</div>
<?php
$content = ob_get_clean();
```

### 6. Renderizar Layout

```php
// Opção 1: Usar a classe Layout diretamente
Layout::setContent($content);
Layout::render();

// Opção 2: Usar a função helper (recomendado)
renderLayout($content, [
    'title' => 'Título da Página',
    'current_page' => 'nome-da-pagina',
    'user_type' => 'admin',
    'css' => ['https://cdn.example.com/style.css'],
    'js' => ['https://cdn.example.com/script.js'],
    'breadcrumbs' => [
        ['title' => 'Início', 'url' => url('/')],
        ['title' => 'Página Atual', 'url' => null]
    ]
]);
```

## 📋 Exemplo Completo

```php
<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../includes/layout.php';

// Verificar permissões
requireAdmin();

// Configurar layout
Layout::setTitle('Gerenciar Cursos');
Layout::setCurrentPage('cursos');
Layout::setUserType('admin');
Layout::addBreadcrumb('Dashboard', admin_url());
Layout::addBreadcrumb('Cursos', null);

// Adicionar notificações
Layout::addNotification('success', 'Sistema Atualizado', 'Layout centralizado funcionando!');

// Conteúdo da página
ob_start();
?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Lista de Cursos</h5>
            </div>
            <div class="card-body">
                <p>Conteúdo da página aqui...</p>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();

// Renderizar layout
renderLayout($content, [
    'title' => 'Gerenciar Cursos',
    'current_page' => 'cursos',
    'user_type' => 'admin',
    'breadcrumbs' => [
        ['title' => 'Dashboard', 'url' => admin_url()],
        ['title' => 'Cursos', 'url' => null]
    ]
]);
?>
```

## 🔄 Migração de Páginas Existentes

### Script Automático

Execute o script de migração:

```bash
php migrate_to_layout.php
```

Este script irá:
1. Fazer backup das páginas existentes
2. Criar versões migradas (.new)
3. Preservar CSS e JS personalizados
4. Manter a funcionalidade existente

### Migração Manual

1. **Remover HTML duplicado**: Remova `<!DOCTYPE html>`, `<head>`, `<body>`, etc.
2. **Remover sidebar**: O sistema adiciona automaticamente
3. **Configurar layout**: Use as funções do sistema
4. **Capturar conteúdo**: Use `ob_start()` e `ob_get_clean()`
5. **Renderizar**: Use `renderLayout()`

## 🎨 Personalização

### CSS Personalizado

```php
Layout::addCSS('assets/css/custom.css');
```

### JS Personalizado

```php
Layout::addJS('assets/js/custom.js');
Layout::addInlineJS('console.log("Custom script");');
```

### Notificações Personalizadas

```php
Layout::addNotification('custom', 'Título', 'Mensagem');
```

## 📱 Responsividade

O sistema é totalmente responsivo:
- **Desktop**: Sidebar fixa à esquerda
- **Tablet**: Sidebar colapsável
- **Mobile**: Sidebar em tela cheia

## 🎯 Vantagens

1. **Consistência**: Todas as páginas têm o mesmo layout
2. **Manutenibilidade**: Mudanças no layout afetam todas as páginas
3. **Performance**: CSS e JS carregados uma vez
4. **SEO**: Estrutura HTML consistente
5. **UX**: Navegação intuitiva e familiar
6. **Desenvolvimento**: Mais rápido criar novas páginas

## 🐛 Solução de Problemas

### Página não carrega
- Verifique se `requireLogin()` ou `requireAdmin()` está sendo chamado
- Confirme se o tipo de usuário está correto

### Menu não funciona
- Verifique se `setCurrentPage()` está configurado
- Confirme se o sistema de URLs está funcionando

### CSS não aplica
- Use `Layout::addCSS()` para CSS personalizado
- Verifique se o arquivo CSS existe

### Notificações não aparecem
- Use `Layout::addNotification()` antes de renderizar
- Verifique se o tipo de notificação está correto

## 📚 Referência da API

### Layout::setTitle($title)
Define o título da página

### Layout::setCurrentPage($page)
Define a página atual para highlight do menu

### Layout::setUserType($type)
Define o tipo de usuário ('admin' ou 'student')

### Layout::addCSS($css)
Adiciona CSS externo

### Layout::addJS($js)
Adiciona JS externo

### Layout::addInlineJS($js)
Adiciona JS inline

### Layout::addBreadcrumb($title, $url)
Adiciona item ao breadcrumb

### Layout::addNotification($type, $title, $message)
Adiciona notificação

### renderLayout($content, $options)
Renderiza o layout com o conteúdo

## 🚀 Próximos Passos

1. **Migrar páginas existentes** usando o script automático
2. **Testar funcionalidade** em todas as páginas
3. **Personalizar** conforme necessário
4. **Remover arquivos antigos** após confirmação
5. **Documentar** mudanças específicas do projeto

---

**Sistema criado para resolver os problemas de layout inconsistente e facilitar a manutenção da plataforma EAD.**
