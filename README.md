# 🐾 PetShop - Cuidado com Carinho

Uma aplicação web elegante e sofisticada para tutores de animais de estimação gerenciarem seus pets, agendamentos e histórico de atendimentos em um único lugar.

![Status](https://img.shields.io/badge/Status-Ativo-brightgreen)
![PHP](https://img.shields.io/badge/PHP-8.0%2B-blue)
![Banco de Dados](https://img.shields.io/badge/Database-SQLite3-lightblue)
![License](https://img.shields.io/badge/License-MIT-green)

---

## 📋 Índice

- [Características](#características)
- [Tecnologias](#tecnologias)
- [Requisitos](#requisitos)
- [Instalação](#instalação)
- [Como Usar](#como-usar)
- [Estrutura do Projeto](#estrutura-do-projeto)
- [Banco de Dados](#banco-de-dados)
- [Funcionalidades](#funcionalidades)
- [Design](#design)
- [Segurança](#segurança)
- [Troubleshooting](#troubleshooting)
- [Licença](#licença)

---

## ✨ Características

### 🎯 Funcionalidades Principais

- **Autenticação Segura**: Sistema de login e cadastro com senhas criptografadas
- **Perfil do Usuário**: Edição completa de dados pessoais e contato
- **Gestão de Animais**: CRUD completo para cadastro de pets
- **Agendamentos**: Sistema inteligente de marcação de atendimentos
- **Histórico**: Registro detalhado de todos os atendimentos realizados
- **Dashboard**: Painel inicial com estatísticas e próximos agendamentos
- **Responsivo**: Interface adaptada para desktop, tablet e mobile

### 🎨 Design Sofisticado

- Gradientes pastéis em tons de lavanda, rosa blush e menta
- Tipografia editorial com fontes serifadas e sans-serif
- Detalhes geométricos delicados e espaço negativo generoso
- Transições suaves e animações elegantes
- Interface minimalista e intuitiva

---

## 🛠️ Tecnologias

| Tecnologia | Versão | Uso |
|-----------|--------|-----|
| **PHP** | 8.0+ | Backend e lógica da aplicação |
| **SQLite3** | 3.0+ | Banco de dados local |
| **PDO** | Nativo | Acesso seguro ao banco de dados |
| **HTML5** | - | Estrutura das páginas |
| **CSS3** | - | Estilização e animações |
| **Bootstrap** | 5.3.0 | Framework CSS (via CDN) |
| **Bootstrap Icons** | 1.11.0 | Ícones (via CDN) |
| **Google Fonts** | - | Tipografia (Playfair Display, Inter) |

---

## 📦 Requisitos

### Mínimos

- **PHP 8.0 ou superior**
- **Extensão PDO SQLite habilitada**
- **Extensão SQLite3 habilitada**
- **Navegador moderno** (Chrome, Firefox, Safari, Edge)

### Recomendados

- **PHP 8.3+**
- **Servidor web** (Apache, Nginx) ou usar PHP built-in server
- **Editor de código** (VSCode, Sublime Text, Notepad++)

### ⚠️ Importante: Habilitar Extensões PDO SQLite

Se ao acessar a aplicação você receber o erro **"could not find driver"**, significa que a extensão PDO SQLite não está habilitada. Veja a seção [Troubleshooting](#troubleshooting) para resolver.

---

## 🚀 Instalação

### Opção 1: PHP Built-in Server (Recomendado para Desenvolvimento)

**Windows:**

```bash
# Navegue até a pasta do projeto
cd C:\caminho\para\petshop

# Inicie o servidor
php -S localhost:8000
```

**Linux/macOS:**

```bash
# Navegue até a pasta do projeto
cd /caminho/para/petshop

# Inicie o servidor
php -S localhost:8000
```

Acesse no navegador: `http://localhost:8000`

### Opção 2: Apache/Nginx

1. **Copie a pasta `petshop` para a raiz do servidor:**
   - Apache: `C:\xampp\htdocs\` (Windows) ou `/var/www/html/` (Linux)
   - Nginx: `/var/www/html/` (Linux)

2. **Acesse no navegador:**
   ```
   http://localhost/petshop
   ```

### Verificar Requisitos

Crie um arquivo `verificar.php` na pasta do projeto:

```php
<?php
echo "=== Verificação de Requisitos ===\n\n";

$requisitos = [
    'PHP 8.0+' => version_compare(PHP_VERSION, '8.0.0', '>='),
    'PDO' => extension_loaded('pdo'),
    'PDO SQLite' => extension_loaded('pdo_sqlite'),
    'SQLite3' => extension_loaded('sqlite3'),
];

foreach ($requisitos as $nome => $status) {
    echo ($status ? '✅' : '❌') . " $nome\n";
}
?>
```

Acesse: `http://localhost:8000/verificar.php`

---

## 📖 Como Usar

### 1️⃣ Primeiro Acesso

1. Acesse `http://localhost:8000`
2. Você será redirecionado automaticamente para a página de login
3. Clique em **"Cadastro"** para criar uma nova conta

### 2️⃣ Criar Conta

1. Preencha os campos:
   - **Nome Completo**: Seu nome
   - **Email**: Um email válido e único
   - **Senha**: Mínimo 6 caracteres
   - **Confirmar Senha**: Deve ser igual à senha

2. Clique em **"Criar Conta"**
3. Você será redirecionado para fazer login

### 3️⃣ Fazer Login

1. Preencha:
   - **Email**: O email cadastrado
   - **Senha**: A senha cadastrada

2. Clique em **"Entrar"**
3. Você será redirecionado para o Dashboard

### 4️⃣ Completar Perfil

1. Clique em **"Perfil"** na navegação
2. Preencha seus dados:
   - Telefone
   - Endereço
   - Cidade, Estado, CEP

3. Clique em **"Salvar Alterações"**

### 5️⃣ Cadastrar Animais

1. Clique em **"Meus Animais"** na navegação
2. Clique em **"+ Novo Animal"**
3. Preencha os dados:
   - **Nome**: Nome do seu pet
   - **Espécie**: Cão, Gato, Pássaro, etc.
   - **Raça**: Raça do animal
   - **Idade**: Em anos
   - **Peso**: Peso do animal
   - **Notas**: Informações adicionais

4. Clique em **"Cadastrar Animal"**

### 6️⃣ Agendar Atendimento

1. Clique em **"Agendamentos"** na navegação
2. Clique em **"+ Novo Agendamento"**
3. Selecione:
   - **Animal**: Um dos seus pets
   - **Serviço**: O serviço desejado
   - **Data e Hora**: Quando deseja o atendimento

4. Clique em **"Agendar"**

### 7️⃣ Visualizar Histórico

1. Clique em **"Histórico"** na navegação
2. Veja todos os seus atendimentos realizados
3. Confira as estatísticas e serviços mais utilizados

---

## 📁 Estrutura do Projeto

```
petshop-manus/
│
├── bd.php                          # Conexão e inicialização do banco de dados
├── index.php                       # Redirecionamento inicial
├── login.php                       # Página de autenticação (login/cadastro)
├── logout.php                      # Encerramento de sessão
├── dashboard.php                   # Painel principal com estatísticas
├── perfil.php                      # Gestão do perfil do usuário
├── animais.php                     # CRUD de animais de estimação
├── agendamentos.php                # CRUD de agendamentos
├── historico.php                   # Histórico de atendimentos
│
├── petshop.db                      # Banco de dados SQLite (criado automaticamente)
├── README.md                       # Este arquivo
├── SOLUCAO_DRIVER_PDO.md          # Guia de solução para erro de driver (múltiplos SOs)
├── SOLUCAO_WINDOWS_PHP_STANDALONE.md  # Guia específico para Windows
└── todo.md                         # Rastreamento de funcionalidades
```

---

## 🗄️ Banco de Dados

### Tabelas

#### **usuarios**
Armazena dados dos tutores de animais.

| Campo | Tipo | Descrição |
|-------|------|-----------|
| id | INTEGER PRIMARY KEY | Identificador único |
| nome | TEXT | Nome completo do usuário |
| email | TEXT UNIQUE | Email único do usuário |
| senha | TEXT | Senha criptografada com bcrypt |
| telefone | TEXT | Telefone de contato |
| endereco | TEXT | Endereço completo |
| cidade | TEXT | Cidade |
| estado | TEXT | Estado (UF) |
| cep | TEXT | CEP |
| foto_perfil | TEXT | URL da foto de perfil |
| criado_em | DATETIME | Data de criação |
| atualizado_em | DATETIME | Data da última atualização |

#### **animais**
Armazena informações dos pets.

| Campo | Tipo | Descrição |
|-------|------|-----------|
| id | INTEGER PRIMARY KEY | Identificador único |
| usuario_id | INTEGER FK | ID do tutor (referência) |
| nome | TEXT | Nome do animal |
| especie | TEXT | Espécie (Cão, Gato, etc.) |
| raca | TEXT | Raça do animal |
| idade | INTEGER | Idade em anos |
| peso | TEXT | Peso do animal |
| foto | TEXT | URL da foto do animal |
| notas | TEXT | Notas adicionais |
| criado_em | DATETIME | Data de criação |
| atualizado_em | DATETIME | Data da última atualização |

#### **servicos**
Armazena os serviços disponíveis.

| Campo | Tipo | Descrição |
|-------|------|-----------|
| id | INTEGER PRIMARY KEY | Identificador único |
| nome | TEXT | Nome do serviço |
| descricao | TEXT | Descrição do serviço |
| duracao_minutos | INTEGER | Duração em minutos |
| criado_em | DATETIME | Data de criação |

**Serviços Pré-configurados:**
- Banho (60 min)
- Tosa (90 min)
- Banho e Tosa (120 min)
- Limpeza de Ouvidos (20 min)
- Corte de Unhas (15 min)
- Escovação (45 min)
- Consulta Veterinária (30 min)
- Vacinação (20 min)

#### **agendamentos**
Armazena os agendamentos de atendimentos.

| Campo | Tipo | Descrição |
|-------|------|-----------|
| id | INTEGER PRIMARY KEY | Identificador único |
| usuario_id | INTEGER FK | ID do tutor |
| animal_id | INTEGER FK | ID do animal |
| servico_id | INTEGER FK | ID do serviço |
| data_agendamento | DATETIME | Data e hora do agendamento |
| status | TEXT | Status (agendado, completed, cancelado) |
| notas | TEXT | Notas do agendamento |
| criado_em | DATETIME | Data de criação |
| atualizado_em | DATETIME | Data da última atualização |

#### **historico_atendimentos**
Armazena o histórico de atendimentos realizados.

| Campo | Tipo | Descrição |
|-------|------|-----------|
| id | INTEGER PRIMARY KEY | Identificador único |
| agendamento_id | INTEGER FK UNIQUE | ID do agendamento |
| usuario_id | INTEGER FK | ID do tutor |
| animal_id | INTEGER FK | ID do animal |
| servico_id | INTEGER FK | ID do serviço |
| data_conclusao | DATETIME | Data de conclusão |
| notas | TEXT | Notas do atendimento |
| criado_em | DATETIME | Data de criação |

---

## 🎯 Funcionalidades

### ✅ Autenticação
- [x] Cadastro de novos usuários
- [x] Login seguro com validação
- [x] Logout com limpeza de sessão
- [x] Proteção de rotas autenticadas
- [ ] Recuperação de senha por email (futuro)

### ✅ Perfil do Usuário
- [x] Visualização de dados pessoais
- [x] Edição de nome, email, telefone
- [x] Edição de endereço completo
- [x] Histórico de criação da conta
- [ ] Upload de foto de perfil (futuro)

### ✅ Gestão de Animais
- [x] Criar novo animal
- [x] Listar todos os animais
- [x] Editar dados do animal
- [x] Deletar animal
- [x] Validação de campos obrigatórios
- [x] Seleção de espécie predefinida
- [x] Notas adicionais

### ✅ Agendamentos
- [x] Criar novo agendamento
- [x] Listar agendamentos futuros
- [x] Editar agendamento
- [x] Cancelar agendamento
- [x] Seleção de animal e serviço
- [x] Escolha de data e hora
- [x] Notas do agendamento

### ✅ Histórico
- [x] Visualizar atendimentos realizados
- [x] Estatísticas de atendimentos
- [x] Serviços mais utilizados
- [x] Detalhes de cada atendimento
- [ ] Filtro por período (futuro)

---

## 🎨 Design

### Paleta de Cores

| Cor | Código | Uso |
|-----|--------|-----|
| Slate Purple | #6b5b95 | Cor primária (títulos, textos principais) |
| Lavanda | #d4a5d4 | Cor secundária (destaques, bordas) |
| Purple | #8b5cf6 | Cor de ação (botões, links) |
| Gradiente | #f3e9f8 → #fce4ec → #e0f2f1 | Fundo principal |
| Texto Secundário | #8b7ba8 | Textos descritivos |

### Tipografia

- **Títulos**: Playfair Display (serifada, 24px-32px)
- **Corpo**: Inter (sans-serif, 13px-16px)
- **Espaçamento**: Generoso, com amplo espaço negativo

### Componentes

- Cards com efeito hover elevado
- Botões com gradiente e transição suave
- Formulários com validação visual
- Ícones do Bootstrap Icons
- Animações CSS suaves (300ms)

---

## 🔒 Segurança

### Implementações de Segurança

- **Criptografia de Senhas**: Uso de `password_hash()` com algoritmo bcrypt
- **Prepared Statements**: PDO com placeholders para prevenir SQL Injection
- **Session Security**: Regeneração de ID após login
- **Sanitização de Saída**: `htmlspecialchars()` em todos os dados exibidos
- **Validação de Entrada**: Verificação de tipos e valores em todos os formulários
- **Proteção de Rotas**: Verificação de sessão antes de acessar páginas protegidas

### Boas Práticas

- Senhas mínimas de 6 caracteres
- Emails únicos no banco de dados
- Timestamps em DATETIME para auditoria
- Soft delete (status) para agendamentos
- Foreign Keys para integridade referencial

---

## 🐛 Troubleshooting

### Erro: "could not find driver"

**Causa**: Extensão PDO SQLite não habilitada no PHP

**Solução para Windows:**

1. Localize seu arquivo `php.ini`:
   ```bash
   php -i | findstr "Loaded Configuration File"
   ```

2. Abra o arquivo com um editor de texto (Notepad++, VSCode, etc.)

3. Procure pelas linhas:
   ```
   ;extension=pdo_sqlite
   ;extension=sqlite3
   ```

4. Remova o ponto-e-vírgula (`;`) do início:
   ```
   extension=pdo_sqlite
   extension=sqlite3
   ```

5. Salve o arquivo (Ctrl+S)

6. Pare o servidor PHP (Ctrl+C no terminal) e reinicie:
   ```bash
   php -S localhost:8000
   ```

**Para Linux/macOS:**

```bash
# Ubuntu/Debian
sudo apt-get install -y php-sqlite3

# macOS (com Homebrew)
brew install php
```

Veja os arquivos `SOLUCAO_DRIVER_PDO.md` e `SOLUCAO_WINDOWS_PHP_STANDALONE.md` para instruções detalhadas.

### Erro: "UNIQUE constraint failed: usuarios.email"

**Causa**: Email já cadastrado

**Solução**: Use um email diferente ou faça login se já tem conta

### Banco de dados não criado

**Causa**: Primeira execução da aplicação

**Solução**: O banco é criado automaticamente ao acessar `login.php`. Aguarde alguns segundos.

### Sessão não persiste

**Causa**: Cookies desabilitados ou sessão expirada

**Solução**: 
- Habilite cookies no navegador
- Faça login novamente
- Limpe cache do navegador (Ctrl+Shift+Delete)

---

## 📝 Nomeação em Português

Toda a aplicação foi desenvolvida com nomeação em **português brasileiro**:

- Variáveis: `usuario_id`, `data_agendamento`, `nome_animal`
- Métodos: `obterConexao()`, `validarEmail()`
- Tabelas: `usuarios`, `animais`, `agendamentos`
- Rótulos: "Meus Animais", "Novo Agendamento", "Histórico"

---

## 📄 Licença

Este projeto está licenciado sob a Licença MIT - livre para uso pessoal e comercial.

---

## 👨‍💻 Desenvolvido com ❤️

**PetShop - Cuidado com Carinho**

Uma aplicação criada para facilitar a vida de tutores de animais de estimação.

---

## 🚀 Próximas Melhorias

- [ ] Upload de fotos de animais
- [ ] Upload de foto de perfil
- [ ] Recuperação de senha por email
- [ ] Notificações de agendamento
- [ ] Exportação de histórico em PDF
- [ ] Dashboard com gráficos
- [ ] Integração com WhatsApp
- [ ] App mobile
- [ ] Múltiplos idiomas
- [ ] Tema escuro

---

Última atualização: Junho de 2026
