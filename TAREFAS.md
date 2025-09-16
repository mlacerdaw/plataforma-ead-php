# 📋 TAREFAS - Plataforma EAD

## 🎯 SPRINT ATUAL: Sistema de Aulas

### 📅 Prazo: 2 semanas
### 👥 Responsável: Micael
### 🎯 Objetivo: Implementar sistema completo de gerenciamento de aulas

---

## 🔥 TAREFAS CRÍTICAS (Esta Semana)

### 1. 🏗️ Backend - Classes PHP

#### ✅ TAREFA 1.1: Criar classe Lesson.php
**Prioridade:** 🔥 ALTA  
**Estimativa:** 4 horas  
**Status:** ⏳ Pendente  

**Descrição:**
Criar classe para gerenciar aulas com CRUD completo

**Checklist:**
- [ ] Estrutura básica da classe
- [ ] Método create() - Criar nova aula
- [ ] Método read() - Listar aulas por curso
- [ ] Método readOne() - Buscar aula por ID
- [ ] Método update() - Atualizar aula
- [ ] Método delete() - Deletar aula
- [ ] Método getByCourse() - Aulas de um curso específico
- [ ] Validação e sanitização de dados
- [ ] Tratamento de erros

**Arquivos a criar/modificar:**
- `classes/Lesson.php` (novo)

---

#### ✅ TAREFA 1.2: Criar classe FileUpload.php
**Prioridade:** 🔥 ALTA  
**Estimativa:** 6 horas  
**Status:** ⏳ Pendente  

**Descrição:**
Classe para gerenciar upload de arquivos (vídeos, PDFs, imagens)

**Checklist:**
- [ ] Validação de tipos de arquivo
- [ ] Validação de tamanho
- [ ] Geração de nomes únicos
- [ ] Upload seguro
- [ ] Redimensionamento de imagens
- [ ] Compressão de vídeos
- [ ] Limpeza de arquivos antigos

**Arquivos a criar/modificar:**
- `classes/FileUpload.php` (novo)
- `uploads/` (pasta para arquivos)

---

### 2. 🎨 Frontend - Interface Admin

#### ✅ TAREFA 2.1: Página de Gerenciamento de Aulas
**Prioridade:** 🔥 ALTA  
**Estimativa:** 8 horas  
**Status:** ⏳ Pendente  

**Descrição:**
Interface para administradores gerenciarem aulas

**Checklist:**
- [ ] Lista de aulas por curso
- [ ] Formulário de criação/edição
- [ ] Upload de vídeos
- [ ] Upload de materiais
- [ ] Editor de conteúdo (WYSIWYG)
- [ ] Preview da aula
- [ ] Ordenação de aulas
- [ ] Status de publicação

**Arquivos a criar/modificar:**
- `admin/aulas.php` (novo)
- `admin/includes/header.php` (modificar)
- `admin/includes/sidebar.php` (modificar)

---

#### ✅ TAREFA 2.2: Editor de Conteúdo
**Prioridade:** 🔥 ALTA  
**Estimativa:** 6 horas  
**Status:** ⏳ Pendente  

**Descrição:**
Editor WYSIWYG para conteúdo das aulas

**Checklist:**
- [ ] Integração com TinyMCE ou CKEditor
- [ ] Upload de imagens inline
- [ ] Formatação de texto
- [ ] Inserção de links
- [ ] Inserção de vídeos
- [ ] Preview em tempo real

**Arquivos a criar/modificar:**
- `admin/includes/editor.php` (novo)
- `admin/aulas.php` (modificar)

---

### 3. 🎥 Player de Vídeo

#### ✅ TAREFA 3.1: Player HTML5 Responsivo
**Prioridade:** 🔥 ALTA  
**Estimativa:** 8 horas  
**Status:** ⏳ Pendente  

**Descrição:**
Player de vídeo customizado para as aulas

**Checklist:**
- [ ] Player HTML5 responsivo
- [ ] Controles customizados
- [ ] Controle de progresso
- [ ] Marcadores de tempo
- [ ] Fullscreen
- [ ] Velocidade de reprodução
- [ ] Qualidade de vídeo
- [ ] Legendas (futuro)

**Arquivos a criar/modificar:**
- `assets/js/video-player.js` (novo)
- `assets/css/video-player.css` (novo)
- `student/aula.php` (novo)

---

## 🔶 TAREFAS IMPORTANTES (Próxima Semana)

### 4. 🎓 Interface do Aluno

#### ✅ TAREFA 4.1: Página de Visualização de Aulas
**Prioridade:** 🔶 MÉDIA  
**Estimativa:** 6 horas  
**Status:** ⏳ Pendente  

**Descrição:**
Interface para alunos assistirem às aulas

**Checklist:**
- [ ] Lista de aulas do curso
- [ ] Player de vídeo integrado
- [ ] Materiais de apoio
- [ ] Navegação entre aulas
- [ ] Marcar como concluída
- [ ] Comentários (futuro)

**Arquivos a criar/modificar:**
- `student/aula.php` (novo)
- `student/curso.php` (modificar)

---

#### ✅ TAREFA 4.2: Sistema de Progresso Básico
**Prioridade:** 🔶 MÉDIA  
**Estimativa:** 4 horas  
**Status:** ⏳ Pendente  

**Descrição:**
Sistema básico para marcar progresso das aulas

**Checklist:**
- [ ] Marcar aula como concluída
- [ ] Calcular progresso do curso
- [ ] Exibir barra de progresso
- [ ] Histórico de aulas assistidas

**Arquivos a criar/modificar:**
- `classes/Progress.php` (novo)
- `student/dashboard.php` (modificar)

---

## 🔷 TAREFAS SECUNDÁRIAS

### 5. 🛠️ Melhorias Técnicas

#### ✅ TAREFA 5.1: Otimizações de Performance
**Prioridade:** 🔷 BAIXA  
**Estimativa:** 4 horas  
**Status:** ⏳ Pendente  

**Checklist:**
- [ ] Cache de consultas
- [ ] Compressão de imagens
- [ ] Lazy loading de vídeos
- [ ] Minificação de CSS/JS

---

#### ✅ TAREFA 5.2: Testes Básicos
**Prioridade:** 🔷 BAIXA  
**Estimativa:** 6 horas  
**Status:** ⏳ Pendente  

**Checklist:**
- [ ] Testes unitários das classes
- [ ] Testes de upload de arquivos
- [ ] Testes de interface
- [ ] Validação de formulários

---

## 📊 MÉTRICAS DE PROGRESSO

### 📈 Progresso do Sprint
- **Total de Tarefas:** 8
- **Concluídas:** 0 (0%)
- **Em Andamento:** 0 (0%)
- **Pendentes:** 8 (100%)

### ⏱️ Tempo Estimado
- **Total:** 48 horas
- **Por Semana:** 24 horas
- **Por Dia:** 4.8 horas

### 🎯 Objetivos por Dia

#### Semana 1
- **Segunda:** Tarefas 1.1 e 1.2 (10h)
- **Terça:** Tarefa 2.1 (8h)
- **Quarta:** Tarefa 2.2 (6h)
- **Quinta:** Tarefa 3.1 (8h)
- **Sexta:** Revisão e ajustes (4h)

#### Semana 2
- **Segunda:** Tarefa 4.1 (6h)
- **Terça:** Tarefa 4.2 (4h)
- **Quarta:** Tarefa 5.1 (4h)
- **Quinta:** Tarefa 5.2 (6h)
- **Sexta:** Testes finais e deploy (4h)

---

## 🚨 BLOQUEADORES E RISCOS

### ⚠️ Riscos Identificados
1. **Upload de vídeos grandes** - Pode ser lento
2. **Compatibilidade de formatos** - Diferentes navegadores
3. **Performance do player** - Vídeos em HD
4. **Segurança de uploads** - Validação de arquivos

### 🛡️ Mitigações
1. **Compressão automática** de vídeos
2. **Múltiplos formatos** (MP4, WebM)
3. **Streaming adaptativo** para diferentes conexões
4. **Validação rigorosa** de tipos de arquivo

---

## 📝 NOTAS E OBSERVAÇÕES

### 💡 Ideias para Implementação
- Usar **Video.js** para o player (mais robusto)
- Implementar **progresso automático** baseado no tempo assistido
- Adicionar **thumbnails** dos vídeos
- Sistema de **favoritos** para aulas

### 🔧 Configurações Necessárias
- Aumentar `upload_max_filesize` no PHP
- Configurar `max_execution_time` para uploads
- Criar pastas de upload com permissões adequadas
- Configurar CDN para vídeos (futuro)

---

## 📞 SUPORTE E CONTATOS

**Desenvolvedor:** Micael  
**Email:** micael@plataforma-ead.com  
**Slack:** #plataforma-ead-dev  
**GitHub:** [Issues do Projeto](https://github.com/seu-usuario/plataforma-ead/issues)  

---

*Última atualização: $(date)*  
*Próxima revisão: $(date -d '+1 day')*
