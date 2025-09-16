# Plataforma EAD - Sistema de Ensino a Distância

Uma plataforma completa de ensino a distância desenvolvida em PHP com interface moderna e responsiva.

## 🚀 Funcionalidades

### Para Administradores
- ✅ Dashboard administrativo com estatísticas
- ✅ Gerenciamento de cursos (criar, editar, excluir)
- ✅ Gerenciamento de turmas
- ✅ Gerenciamento de alunos/usuários
- ✅ Sistema de autenticação seguro

### Para Alunos
- ✅ Dashboard do aluno
- ✅ Visualização de cursos matriculados
- ✅ Acompanhamento de progresso
- ✅ Cursos disponíveis para matrícula
- ✅ Interface responsiva e moderna

## 🛠️ Tecnologias Utilizadas

- **Backend**: PHP 7.4+
- **Banco de Dados**: MySQL/MariaDB
- **Frontend**: Bootstrap 5, HTML5, CSS3, JavaScript
- **Ícones**: Font Awesome 6
- **Segurança**: PDO, password_hash, sessões seguras

## 📋 Pré-requisitos

- PHP 7.4 ou superior
- MySQL 5.7 ou MariaDB 10.3+
- Servidor web (Apache/Nginx)
- Extensões PHP: PDO, PDO_MySQL, session

## 🔧 Instalação

### 1. Clone o repositório
```bash
git clone https://github.com/seu-usuario/plataforma-ead.git
cd plataforma-ead
```

### 2. Configure o banco de dados
1. Crie um banco de dados MySQL chamado `plataforma_ead`
2. Execute o arquivo `database.sql` para criar as tabelas e dados iniciais:
```sql
mysql -u root -p plataforma_ead < database.sql
```

### 3. Configure a conexão
Edite o arquivo `config/database.php` com suas credenciais:
```php
private $host = 'localhost';
private $db_name = 'plataforma_ead';
private $username = 'seu_usuario';
private $password = 'sua_senha';
```

### 4. Configure o servidor web
- **Apache**: Certifique-se de que o mod_rewrite está habilitado
- **Nginx**: Configure as regras de rewrite apropriadas

### 5. Acesse a aplicação
Abra seu navegador e acesse: `http://localhost/plataforma-ead`

## 👥 Contas de Demonstração

### Administrador
- **Email**: admin@plataforma.com
- **Senha**: password

### Aluno Demo
- **Email**: aluno@demo.com
- **Senha**: password

## 📁 Estrutura do Projeto

```
plataforma-ead/
├── config/
│   ├── database.php      # Configuração do banco
│   └── session.php       # Configuração de sessões
├── classes/
│   ├── User.php          # Classe para usuários
│   ├── Course.php        # Classe para cursos
│   └── Classroom.php     # Classe para turmas
├── admin/
│   ├── dashboard.php     # Dashboard administrativo
│   ├── cursos.php        # Gerenciar cursos
│   ├── turmas.php        # Gerenciar turmas
│   └── alunos.php        # Gerenciar alunos
├── student/
│   ├── dashboard.php     # Dashboard do aluno
│   ├── meus-cursos.php   # Cursos do aluno
│   └── cursos-disponiveis.php # Cursos disponíveis
├── database.sql          # Script do banco de dados
├── login.php             # Página de login
├── logout.php            # Logout
└── index.php             # Página inicial
```

## 🔒 Segurança

- Senhas são criptografadas com `password_hash()`
- Proteção contra SQL Injection com PDO
- Sessões seguras com regeneração de ID
- Validação de entrada em todos os formulários
- Headers de segurança configurados

## 🎨 Interface

- Design responsivo com Bootstrap 5
- Interface moderna com gradientes e sombras
- Ícones Font Awesome para melhor UX
- Animações suaves e transições
- Tema consistente em toda aplicação

## 🚀 Próximas Funcionalidades

- [ ] Sistema de matrícula online
- [ ] Upload de vídeos e materiais
- [ ] Sistema de avaliações e provas
- [ ] Chat em tempo real
- [ ] Certificados automáticos
- [ ] Relatórios avançados
- [ ] API REST
- [ ] Notificações por email

## 🤝 Contribuição

1. Faça um fork do projeto
2. Crie uma branch para sua feature (`git checkout -b feature/AmazingFeature`)
3. Commit suas mudanças (`git commit -m 'Add some AmazingFeature'`)
4. Push para a branch (`git push origin feature/AmazingFeature`)
5. Abra um Pull Request

## 📝 Licença

Este projeto está sob a licença MIT. Veja o arquivo `LICENSE` para mais detalhes.

## 📞 Suporte

Para suporte e dúvidas, entre em contato:
- Email: suporte@plataforma-ead.com
- GitHub Issues: [Abrir uma issue](https://github.com/seu-usuario/plataforma-ead/issues)

---

Desenvolvido com ❤️ para facilitar o ensino a distância.
