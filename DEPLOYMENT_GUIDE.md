# Guia de Deployment - Sistema de Layout

## 🚨 PROBLEMA IDENTIFICADO

O erro indica que o arquivo `includes/layout.php` não existe no servidor:

```
Warning: require_once(/home/u795522601/domains/portal-ead.nortweb.com.br/public_html/../includes/layout.php): Failed to open stream: No such file or directory
```

## ✅ SOLUÇÃO

### 1. Arquivos Necessários

Os seguintes arquivos **DEVEM** existir no servidor:

```
📁 includes/
├── layout.php          # ⚠️ AUSENTE - PRINCIPAL
├── url_helper.php      # ⚠️ AUSENTE
└── router.php          # ⚠️ AUSENTE

📁 assets/
├── css/
│   └── modern-theme.css # ⚠️ AUSENTE
└── js/
    └── theme-toggle.js  # ⚠️ AUSENTE

📁 config/
├── database.php         # ⚠️ AUSENTE
├── session.php          # ⚠️ AUSENTE
└── security_config.php  # ⚠️ AUSENTE

📁 classes/
├── User.php             # ⚠️ AUSENTE
├── Course.php           # ⚠️ AUSENTE
├── Classroom.php        # ⚠️ AUSENTE
├── Lesson.php           # ⚠️ AUSENTE
├── Quiz.php             # ⚠️ AUSENTE
├── Progress.php         # ⚠️ AUSENTE
├── Certificate.php      # ⚠️ AUSENTE
├── Notification.php     # ⚠️ AUSENTE
├── Report.php           # ⚠️ AUSENTE
├── Security.php         # ⚠️ AUSENTE
└── Enrollment.php       # ⚠️ AUSENTE

📁 templates/
├── header.php           # ⚠️ AUSENTE
├── footer.php           # ⚠️ AUSENTE
├── admin_sidebar.php    # ⚠️ AUSENTE
└── student_sidebar.php  # ⚠️ AUSENTE

📁 middleware/
└── security_middleware.php # ⚠️ AUSENTE

📁 helpers/
└── security_helpers.php    # ⚠️ AUSENTE
```

### 2. Como Corrigir

#### Opção A: Upload Manual (Recomendado)

1. **Baixe o pacote de deployment:**
   ```bash
   # O arquivo deployment_package.tar.gz já foi criado
   # Contém todos os arquivos necessários
   ```

2. **Envie para o servidor via FTP/SFTP:**
   - Conecte no seu servidor
   - Navegue até `/home/u795522601/domains/portal-ead.nortweb.com.br/public_html/`
   - Faça upload do arquivo `deployment_package.tar.gz`

3. **Extraia no servidor:**
   ```bash
   cd /home/u795522601/domains/portal-ead.nortweb.com.br/public_html/
   tar -xzf deployment_package.tar.gz
   ```

4. **Defina permissões corretas:**
   ```bash
   chmod -R 755 includes assets config classes middleware helpers templates
   chmod 644 includes/*.php assets/css/*.css assets/js/*.js config/*.php classes/*.php middleware/*.php helpers/*.php templates/*.php
   ```

5. **Teste:**
   - Acesse: `https://portal-ead.nortweb.com.br/install_on_server.php`
   - Verifique se todos os arquivos estão presentes

#### Opção B: Upload Individual

Se preferir enviar arquivo por arquivo:

1. **Envie estes arquivos prioritários primeiro:**
   - `includes/layout.php` ⭐ **CRÍTICO**
   - `includes/url_helper.php`
   - `includes/router.php`
   - `assets/css/modern-theme.css`
   - `config/database.php`
   - `config/session.php`

2. **Depois envie as classes:**
   - `classes/User.php`
   - `classes/Course.php`
   - `classes/Classroom.php`
   - (todas as outras classes)

3. **Por último, templates:**
   - `templates/header.php`
   - `templates/footer.php`
   - `templates/admin_sidebar.php`
   - `templates/student_sidebar.php`

### 3. Verificação

Após enviar os arquivos, execute:

```bash
# No servidor
php install_on_server.php
```

Este script irá:
- ✅ Verificar se todos os arquivos estão presentes
- ✅ Testar se o sistema de layout funciona
- ✅ Verificar permissões
- ✅ Dar instruções de correção se necessário

### 4. Teste Final

Após corrigir, teste estas páginas:

- `https://portal-ead.nortweb.com.br/dashboard.php`
- `https://portal-ead.nortweb.com.br/admin/dashboard.php`
- `https://portal-ead.nortweb.com.br/student/dashboard.php`

## 🔧 Scripts de Ajuda

### fix_permissions.sh
```bash
#!/bin/bash
echo 'Corrigindo permissões...'
chmod -R 755 includes assets config classes middleware helpers templates admin student
chmod 644 includes/*.php assets/css/*.css assets/js/*.js config/*.php classes/*.php middleware/*.php helpers/*.php templates/*.php
echo 'Permissões corrigidas!'
```

### install_on_server.php
Script PHP que verifica se tudo está funcionando no servidor.

## 📋 Checklist de Deployment

- [ ] Upload do `deployment_package.tar.gz`
- [ ] Extração no diretório correto
- [ ] Definição de permissões
- [ ] Execução do `install_on_server.php`
- [ ] Teste das páginas principais
- [ ] Verificação do layout funcionando

## 🚨 Importante

**O arquivo `includes/layout.php` é CRÍTICO** - sem ele, nenhuma página funcionará.

Este arquivo contém todo o sistema de layout centralizado que implementamos.

## 📞 Suporte

Se ainda tiver problemas após seguir este guia:

1. Execute `install_on_server.php` no servidor
2. Verifique quais arquivos ainda estão ausentes
3. Envie apenas os arquivos que estão faltando
4. Teste novamente

---

**Resumo:** Você precisa enviar os arquivos do sistema de layout para o servidor. O pacote `deployment_package.tar.gz` contém tudo que é necessário.
