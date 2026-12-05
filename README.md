# Daily Diary Management System
 
Sistema web para gerenciamento de diário pessoal desenvolvido em **PHP puro (PDO)** com **PostgreSQL**, contando com autenticação de usuários, controle de sessão e operações completas de CRUD para registro de notas.
 
## Funcionalidades
 
### Autenticação e Usuários
- **Login e Logout:** autenticação via sessão PHP (`$_SESSION['user_info']`) com verificação de senha usando `password_verify()`.
- **Proteção de Rotas:** validação de sessão ativa em `login/verifica_user.php`, redirecionando usuários não autenticados para a tela de login.
- **Cadastro de Usuários:** validação de tamanho de nome de usuário (5 a 120 caracteres), senha mínima (5 caracteres), checagem de duplicidade e armazenamento seguro com `password_hash()`.
- **Alteração de Senha:** atualização de credenciais mediante confirmação da senha atual e validação da nova senha.
 
### Gerenciamento de Notas (CRUD)
- **Criar (`app/create.php`):** cadastro de novas notas com validação de título (3 a 120 caracteres) e conteúdo obrigatório.
- **Listar (`app/select.php`):** exibição de todas as notas cadastradas com ID, título e prévia do texto (primeiros 50 caracteres).
- **Visualizar (`app/select_where.php`):** leitura completa de uma nota específica a partir do seu ID.
- **Editar (`app/update.php`):** carregamento e atualização de título e conteúdo de uma nota existente.
- **Excluir (`app/delete.php`):** remoção de notas via requisição `POST` com confirmação prévia no navegador.
 
### Segurança e Tratamento de Erros
- **Prepared Statements (PDO):** consultas parametrizadas para prevenção contra SQL Injection.
- **Escape de Saída:** sanitização de conteúdo renderizado em HTML com `htmlspecialchars()` contra XSS.
- **Isolamento de Credenciais:** o arquivo `database/config.php` é ignorado pelo Git (`.gitignore`), utilizando `database/config_example.php` como modelo.
- **Tratamento de Falha de Conexão:** erros na conexão com o PostgreSQL são armazenados em sessão e exibidos em `includes/error_db.php`.
 
## Tecnologias Utilizadas
 
- **PHP 8 ou superior** (extensões `pdo_pgsql` e `mbstring`)
- **PostgreSQL**
- **HTML5**
- **CSS** *(planejado: `style/style.css` ainda está vazio e não é carregado pelas páginas)*
- **JavaScript** *(confirmações e alertas nativos de fluxo)*
 
## Estrutura do Projeto
 
```text
diario/
├── app/
│   ├── create.php          # Criação de novas notas
│   ├── delete.php          # Exclusão de notas via POST
│   ├── select.php          # Listagem geral de notas
│   ├── select_where.php    # Visualização individual de nota
│   └── update.php          # Edição de notas existentes
├── database/
│   └── config_example.php  # Modelo de configuração da conexão PDO
├── extra/
│   └── database.md         # Diagrama ER e script SQL do banco
├── includes/
│   ├── error_db.php        # Página de erro de conexão com o banco
│   └── functions.php       # Funções reutilizáveis de acesso ao banco
├── login/
│   ├── cadastra_user.php   # Cadastro de novos usuários
│   ├── change_password.php # Alteração de senha do usuário logado
│   ├── login.php           # Tela e lógica de autenticação
│   ├── logout.php          # Encerramento de sessão
│   └── verifica_user.php   # Verificação de sessão ativa
├── style/
│   └── style.css           # Folha de estilos (ainda vazia)
├── .gitignore
├── index.php               # Página inicial e navegação
└── README.md
```
 
## Banco de Dados
 
### Diagrama Entidade-Relacionamento
 
```mermaid
erDiagram
 
diary {
    id INT pk
    title VARCHAR(120)
    note TEXT
    created_at TIMESTAMPTZ
    updated_at TIMESTAMPTZ
}
 
users {
    id INT pk
    password VARCHAR(255)
    username VARCHAR(255)
}
```
 
### Script SQL (PostgreSQL)
 
```sql
CREATE TABLE diary (
    id SERIAL PRIMARY KEY,
    title VARCHAR(120) NOT NULL,
    note TEXT NOT NULL,
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);
 
CREATE TABLE users (
    id SERIAL PRIMARY KEY,
    password VARCHAR(255) NOT NULL,
    username VARCHAR(255) UNIQUE NOT NULL
);
```
 
## Como Executar Localmente
 
### Pré-requisitos
- **PHP 8 ou superior** instalado com as extensões `pdo_pgsql` e `mbstring` habilitadas.
- **PostgreSQL** em execução.
 
### Passo a passo
 
1. **Clone o repositório:**
```bash
git clone https://github.com/LucasRetameroBortoletto/Daily-diary-management-system.git
cd Daily-diary-management-system
```
 
2. **Crie o banco de dados e as tabelas:**
   Crie um banco no PostgreSQL e execute o script SQL presente em `extra/database.md` (ou na seção acima).
 
3. **Configure a conexão com o banco:**
   Copie ou renomeie `database/config_example.php` para `database/config.php` e preencha suas credenciais:
```php
$host = 'localhost';
$pass = 'sua_senha';
$user = 'seu_usuario';
$dbname = 'nome_do_banco';
```
 
4. **Crie o primeiro usuário:**
   A página `login/cadastra_user.php` exige uma sessão autenticada (`verifica_user.php`), então o primeiro usuário precisa ser inserido diretamente no banco. Primeiro, gere o hash da senha:
```bash
php -r "echo password_hash('suasenha', PASSWORD_DEFAULT);"
```
   Depois, insira o usuário com o hash gerado (use um nome de usuário com 5 caracteres ou mais, como o cadastro exige):
```sql
INSERT INTO users (username, password) VALUES ('seu_usuario', 'HASH_GERADO');
```
 
5. **Inicie o servidor local a partir da raiz do projeto:**
   > Os links internos utilizam caminhos absolutos a partir da raiz (`/app/...`, `/login/...`), portanto o servidor deve ser iniciado diretamente no diretório raiz do projeto.
 
```bash
php -S localhost:8000
```
 
6. **Acesse no navegador:**
   Abra `http://localhost:8000/login/login.php`.
 
## Rotas Principais
 
| Rota | Acesso | Descrição |
| :--- | :--- | :--- |
| `/index.php` | Público* | Menu principal de navegação |
| `/login/login.php` | Público | Autenticação de usuário |
| `/login/logout.php` | Autenticado | Encerramento da sessão |
| `/login/cadastra_user.php` | Autenticado | Cadastro de novo usuário |
| `/login/change_password.php` | Autenticado | Alteração de senha |
| `/app/select.php` | Autenticado | Listagem de todas as notas |
| `/app/select_where.php?id={id}` | Autenticado | Visualização completa de uma nota |
| `/app/create.php` | Autenticado | Criação de nova nota |
| `/app/update.php?id={id}` | Autenticado | Edição de nota existente |
| `/app/delete.php` | Autenticado (`POST`) | Exclusão de nota |
 
*\*As ações acessadas a partir do menu em `index.php` exigem sessão ativa.*
 
## Limitações Conhecidas
 
Pontos ainda não implementados, registrados para evitar surpresas:
 
- **Notas compartilhadas:** a tabela `diary` não tem `user_id`, então qualquer usuário autenticado pode listar, editar e excluir as notas de todos.
- **Sem proteção CSRF:** os formulários, incluindo a exclusão via `POST`, não usam token.
- **Sessão:** guarda a linha do usuário, incluindo o hash da senha, e não regenera o ID da sessão após o login.
- **Campos de senha:** os formulários devolvem a senha digitada no HTML quando a página recarrega com erro de validação.
- **Mensagens de erro do banco:** a mensagem da exceção do PDO é exibida na tela, o que ajuda no desenvolvimento, mas não é adequado para produção.
- **`updated_at`:** não é atualizado ao editar uma nota.
 
## Autor
 
Desenvolvido por **Lucas Retamero Bortoletto**.

