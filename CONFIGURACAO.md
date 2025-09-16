# ⚙️ CONFIGURAÇÃO - Plataforma EAD

## 🎯 Visão Geral
Este arquivo contém todas as configurações necessárias para o desenvolvimento e deploy da plataforma EAD.

---

## 🛠️ CONFIGURAÇÕES DO AMBIENTE

### 📋 Pré-requisitos
- **PHP:** 7.4+ (recomendado 8.0+)
- **MySQL:** 5.7+ ou MariaDB 10.3+
- **Servidor Web:** Apache 2.4+ ou Nginx 1.18+
- **Extensões PHP:** PDO, PDO_MySQL, GD, mbstring, fileinfo

### 🔧 Configurações PHP (php.ini)
```ini
# Upload de arquivos
upload_max_filesize = 100M
post_max_size = 100M
max_execution_time = 300
max_input_time = 300
memory_limit = 256M

# Extensões necessárias
extension=pdo
extension=pdo_mysql
extension=gd
extension=mbstring
extension=fileinfo
extension=curl
extension=json
extension=openssl

# Configurações de sessão
session.cookie_httponly = 1
session.cookie_secure = 1
session.use_strict_mode = 1
session.cookie_samesite = "Strict"

# Configurações de segurança
expose_php = Off
allow_url_fopen = Off
allow_url_include = Off
```

### 🗄️ Configurações MySQL
```sql
-- Configurações recomendadas
SET GLOBAL max_allowed_packet = 64M;
SET GLOBAL innodb_buffer_pool_size = 1G;
SET GLOBAL query_cache_size = 64M;
SET GLOBAL query_cache_limit = 2M;

-- Configurações de charset
SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;
SET COLLATION_CONNECTION = utf8mb4_unicode_ci;
```

---

## 📁 ESTRUTURA DE DIRETÓRIOS

### 🏗️ Estrutura Atual
```
plataforma-ead/
├── admin/                    # Interface administrativa
│   ├── aulas.php            # Gerenciar aulas
│   ├── cursos.php           # Gerenciar cursos
│   ├── turmas.php           # Gerenciar turmas
│   ├── alunos.php           # Gerenciar alunos
│   ├── dashboard.php        # Dashboard admin
│   └── perfil.php           # Perfil do admin
├── student/                  # Interface do aluno
│   ├── dashboard.php        # Dashboard do aluno
│   ├── meus-cursos.php      # Cursos matriculados
│   ├── cursos-disponiveis.php # Cursos disponíveis
│   ├── aula.php             # Visualizar aula
│   └── perfil.php           # Perfil do aluno
├── classes/                  # Classes PHP
│   ├── User.php             # Gerenciar usuários
│   ├── Course.php           # Gerenciar cursos
│   ├── Classroom.php        # Gerenciar turmas
│   ├── Lesson.php           # Gerenciar aulas (a criar)
│   ├── FileUpload.php       # Upload de arquivos (a criar)
│   └── Progress.php         # Progresso do aluno (a criar)
├── config/                   # Configurações
│   ├── database.php         # Conexão com banco
│   └── session.php          # Configuração de sessões
├── assets/                   # Recursos estáticos
│   ├── css/                 # Estilos CSS
│   ├── js/                  # Scripts JavaScript
│   ├── images/              # Imagens
│   └── fonts/               # Fontes
├── uploads/                  # Arquivos enviados
│   ├── videos/              # Vídeos das aulas
│   ├── materials/           # Materiais de apoio
│   ├── images/              # Imagens
│   └── certificates/        # Certificados
├── includes/                 # Arquivos incluídos
│   ├── header.php           # Cabeçalho comum
│   ├── footer.php           # Rodapé comum
│   ├── sidebar.php          # Barra lateral
│   └── functions.php        # Funções auxiliares
├── api/                      # API REST (futuro)
│   ├── auth/                # Autenticação
│   ├── courses/             # Endpoints de cursos
│   └── users/               # Endpoints de usuários
├── tests/                    # Testes automatizados
│   ├── unit/                # Testes unitários
│   ├── integration/         # Testes de integração
│   └── e2e/                 # Testes end-to-end
├── docs/                     # Documentação
│   ├── api/                 # Documentação da API
│   ├── user/                # Manual do usuário
│   └── dev/                 # Documentação técnica
└── logs/                     # Logs do sistema
    ├── error.log            # Log de erros
    ├── access.log           # Log de acessos
    └── debug.log            # Log de debug
```

### 📁 Diretórios a Criar
- [ ] `assets/css/` - Estilos CSS customizados
- [ ] `assets/js/` - Scripts JavaScript
- [ ] `assets/images/` - Imagens do sistema
- [ ] `uploads/videos/` - Vídeos das aulas
- [ ] `uploads/materials/` - Materiais de apoio
- [ ] `uploads/images/` - Imagens enviadas
- [ ] `uploads/certificates/` - Certificados gerados
- [ ] `includes/` - Arquivos comuns
- [ ] `api/` - API REST
- [ ] `tests/` - Testes automatizados
- [ ] `docs/` - Documentação
- [ ] `logs/` - Logs do sistema

---

## 🔧 CONFIGURAÇÕES DE DESENVOLVIMENTO

### 📦 Dependências PHP
```json
{
    "require": {
        "php": ">=7.4",
        "ext-pdo": "*",
        "ext-pdo_mysql": "*",
        "ext-gd": "*",
        "ext-mbstring": "*",
        "ext-fileinfo": "*",
        "ext-curl": "*",
        "ext-json": "*",
        "ext-openssl": "*"
    },
    "require-dev": {
        "phpunit/phpunit": "^9.0",
        "squizlabs/php_codesniffer": "^3.0",
        "phpstan/phpstan": "^1.0"
    }
}
```

### 📦 Dependências Frontend
```json
{
    "dependencies": {
        "bootstrap": "^5.1.3",
        "font-awesome": "^6.0.0",
        "video.js": "^8.0.0",
        "tinymce": "^6.0.0",
        "chart.js": "^3.0.0",
        "axios": "^0.24.0"
    },
    "devDependencies": {
        "webpack": "^5.0.0",
        "sass": "^1.0.0",
        "babel": "^7.0.0"
    }
}
```

### 🐳 Docker Configuration
```dockerfile
# Dockerfile
FROM php:8.0-apache

# Instalar extensões PHP
RUN docker-php-ext-install pdo pdo_mysql gd mbstring

# Instalar Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Configurar Apache
RUN a2enmod rewrite
COPY .docker/apache.conf /etc/apache2/sites-available/000-default.conf

# Configurar permissões
RUN chown -R www-data:www-data /var/www/html
RUN chmod -R 755 /var/www/html

EXPOSE 80
```

### 🐳 Docker Compose
```yaml
version: '3.8'
services:
  web:
    build: .
    ports:
      - "80:80"
    volumes:
      - .:/var/www/html
      - ./uploads:/var/www/html/uploads
    environment:
      - DB_HOST=db
      - DB_NAME=plataforma_ead
      - DB_USER=root
      - DB_PASS=password

  db:
    image: mysql:8.0
    environment:
      - MYSQL_ROOT_PASSWORD=password
      - MYSQL_DATABASE=plataforma_ead
    volumes:
      - mysql_data:/var/lib/mysql
    ports:
      - "3306:3306"

  redis:
    image: redis:alpine
    ports:
      - "6379:6379"

volumes:
  mysql_data:
```

---

## 🔒 CONFIGURAÇÕES DE SEGURANÇA

### 🛡️ Headers de Segurança
```php
// config/security.php
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Content-Security-Policy: default-src \'self\'; script-src \'self\' \'unsafe-inline\' cdn.jsdelivr.net; style-src \'self\' \'unsafe-inline\' cdnjs.cloudflare.com; img-src \'self\' data: https:; font-src \'self\' cdnjs.cloudflare.com;');
```

### 🔐 Configurações de Sessão
```php
// config/session.php
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 1);
ini_set('session.use_strict_mode', 1);
ini_set('session.cookie_samesite', 'Strict');
ini_set('session.gc_maxlifetime', 3600);
ini_set('session.gc_probability', 1);
ini_set('session.gc_divisor', 100);
```

### 🔑 Configurações de Upload
```php
// config/upload.php
return [
    'max_file_size' => 100 * 1024 * 1024, // 100MB
    'allowed_types' => [
        'video' => ['mp4', 'webm', 'avi', 'mov'],
        'document' => ['pdf', 'doc', 'docx', 'ppt', 'pptx'],
        'image' => ['jpg', 'jpeg', 'png', 'gif', 'webp']
    ],
    'upload_path' => __DIR__ . '/../uploads/',
    'temp_path' => __DIR__ . '/../temp/'
];
```

---

## 🌐 CONFIGURAÇÕES DE PRODUÇÃO

### 🚀 Apache Virtual Host
```apache
<VirtualHost *:80>
    ServerName plataforma-ead.com
    DocumentRoot /var/www/html/plataforma-ead
    
    <Directory /var/www/html/plataforma-ead>
        AllowOverride All
        Require all granted
        
        # Segurança
        Options -Indexes
        ServerTokens Prod
        
        # Cache
        <FilesMatch "\.(css|js|png|jpg|jpeg|gif|ico|svg)$">
            ExpiresActive On
            ExpiresDefault "access plus 1 month"
        </FilesMatch>
    </Directory>
    
    # Logs
    ErrorLog ${APACHE_LOG_DIR}/plataforma-ead_error.log
    CustomLog ${APACHE_LOG_DIR}/plataforma-ead_access.log combined
</VirtualHost>
```

### 🌐 Nginx Configuration
```nginx
server {
    listen 80;
    server_name plataforma-ead.com;
    root /var/www/html/plataforma-ead;
    index index.php;

    # Segurança
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header X-Content-Type-Options "nosniff" always;

    # Cache
    location ~* \.(css|js|png|jpg|jpeg|gif|ico|svg)$ {
        expires 1M;
        add_header Cache-Control "public, immutable";
    }

    # PHP
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.0-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    # Uploads
    location /uploads {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }
}
```

### 🔒 SSL Configuration
```apache
<VirtualHost *:443>
    ServerName plataforma-ead.com
    DocumentRoot /var/www/html/plataforma-ead
    
    SSLEngine on
    SSLCertificateFile /etc/ssl/certs/plataforma-ead.crt
    SSLCertificateKeyFile /etc/ssl/private/plataforma-ead.key
    
    # Headers de segurança
    Header always set Strict-Transport-Security "max-age=31536000; includeSubDomains"
    Header always set X-Content-Type-Options nosniff
    Header always set X-Frame-Options DENY
    Header always set X-XSS-Protection "1; mode=block"
</VirtualHost>
```

---

## 📊 CONFIGURAÇÕES DE MONITORAMENTO

### 📈 Logs
```php
// config/logging.php
return [
    'error_log' => __DIR__ . '/../logs/error.log',
    'access_log' => __DIR__ . '/../logs/access.log',
    'debug_log' => __DIR__ . '/../logs/debug.log',
    'log_level' => 'INFO',
    'max_file_size' => 10 * 1024 * 1024, // 10MB
    'max_files' => 5
];
```

### 📊 Métricas
```php
// config/metrics.php
return [
    'enabled' => true,
    'database' => [
        'host' => 'localhost',
        'name' => 'plataforma_ead_metrics',
        'user' => 'metrics_user',
        'pass' => 'metrics_password'
    ],
    'collectors' => [
        'page_views' => true,
        'user_actions' => true,
        'performance' => true,
        'errors' => true
    ]
];
```

---

## 🧪 CONFIGURAÇÕES DE TESTE

### 🔬 PHPUnit
```xml
<!-- phpunit.xml -->
<phpunit>
    <testsuites>
        <testsuite name="Unit">
            <directory>tests/unit</directory>
        </testsuite>
        <testsuite name="Integration">
            <directory>tests/integration</directory>
        </testsuite>
    </testsuites>
    <coverage>
        <include>
            <directory>classes</directory>
        </include>
    </coverage>
</phpunit>
```

### 🎭 Test Database
```sql
-- Criar banco de teste
CREATE DATABASE plataforma_ead_test;
CREATE USER 'test_user'@'localhost' IDENTIFIED BY 'test_password';
GRANT ALL PRIVILEGES ON plataforma_ead_test.* TO 'test_user'@'localhost';
FLUSH PRIVILEGES;
```

---

## 📱 CONFIGURAÇÕES MOBILE

### 📲 PWA Manifest
```json
{
    "name": "Plataforma EAD",
    "short_name": "EAD",
    "description": "Sistema de Ensino a Distância",
    "start_url": "/",
    "display": "standalone",
    "background_color": "#667eea",
    "theme_color": "#764ba2",
    "icons": [
        {
            "src": "assets/images/icon-192.png",
            "sizes": "192x192",
            "type": "image/png"
        },
        {
            "src": "assets/images/icon-512.png",
            "sizes": "512x512",
            "type": "image/png"
        }
    ]
}
```

### 📱 Service Worker
```javascript
// assets/js/sw.js
const CACHE_NAME = 'plataforma-ead-v1';
const urlsToCache = [
    '/',
    '/assets/css/style.css',
    '/assets/js/app.js',
    '/assets/images/logo.png'
];

self.addEventListener('install', event => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then(cache => cache.addAll(urlsToCache))
    );
});
```

---

## 🚀 CONFIGURAÇÕES DE DEPLOY

### 📦 Script de Deploy
```bash
#!/bin/bash
# deploy.sh

# Backup do banco
mysqldump -u root -p plataforma_ead > backup_$(date +%Y%m%d_%H%M%S).sql

# Backup dos uploads
tar -czf uploads_backup_$(date +%Y%m%d_%H%M%S).tar.gz uploads/

# Deploy do código
git pull origin main

# Instalar dependências
composer install --no-dev --optimize-autoloader

# Limpar cache
php artisan cache:clear
php artisan config:cache
php artisan route:cache

# Configurar permissões
chmod -R 755 .
chmod -R 777 uploads/
chmod -R 777 logs/

# Reiniciar serviços
sudo systemctl reload apache2
sudo systemctl reload php8.0-fpm

echo "Deploy concluído com sucesso!"
```

### 🔄 CI/CD Pipeline
```yaml
# .github/workflows/deploy.yml
name: Deploy to Production

on:
  push:
    branches: [ main ]

jobs:
  deploy:
    runs-on: ubuntu-latest
    
    steps:
    - uses: actions/checkout@v2
    
    - name: Setup PHP
      uses: shivammathur/setup-php@v2
      with:
        php-version: '8.0'
        
    - name: Install dependencies
      run: composer install --no-dev --optimize-autoloader
      
    - name: Run tests
      run: phpunit
      
    - name: Deploy to server
      run: |
        rsync -avz --delete . user@server:/var/www/html/plataforma-ead/
        ssh user@server 'cd /var/www/html/plataforma-ead && ./deploy.sh'
```

---

## 📋 CHECKLIST DE CONFIGURAÇÃO

### ✅ Ambiente de Desenvolvimento
- [ ] PHP 7.4+ instalado
- [ ] MySQL 5.7+ instalado
- [ ] Apache/Nginx configurado
- [ ] Extensões PHP instaladas
- [ ] Composer instalado
- [ ] Git configurado
- [ ] Editor configurado

### ✅ Ambiente de Produção
- [ ] Servidor configurado
- [ ] SSL certificado instalado
- [ ] Banco de dados configurado
- [ ] Backup automático configurado
- [ ] Monitoramento configurado
- [ ] Logs configurados
- [ ] CDN configurado (opcional)

### ✅ Segurança
- [ ] Headers de segurança configurados
- [ ] Uploads seguros configurados
- [ ] Sessões seguras configuradas
- [ ] Validação de entrada implementada
- [ ] Rate limiting configurado
- [ ] Firewall configurado

---

*Última atualização: $(date)*  
*Próxima revisão: $(date -d '+1 month')*
