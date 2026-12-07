# Daily Diary Management System
 
Sistema web para gerenciamento de diário pessoal desenvolvido em **PHP puro (PDO)** com **PostgreSQL**, organizado em **Programação Orientada a Objetos** (models, interfaces e repositories). Conta com autenticação de usuários, controle de sessão e operações completas de CRUD para registro de notas, sem bibliotecas externas.
 
## Funcionalidades
 
### Autenticação e Usuários
- **Login e Logout:** autenticação via sessão PHP (`$_SESSION['user_info']`) com verificação de senha usando `password_verify()`. Em caso de falha, a mensagem é genérica ("Usuário ou senha incorretos"), sem indicar qual dos dois campos errou.
- **Proteção de Rotas:** validação de sessão ativa em `public/login/verifica_user.php`, redirecionando usuários não autenticados para a tela de login.
- **Fluxo de Primeiro Acesso:** se não existir nenhum usuário no banco, o `index.php` redireciona direto para a tela de cadastro, que nesse caso não exige login. Após criar a conta, o usuário é levado à tela de login.
- **Cadastro de Usuários:** validação de tamanho de nome de usuário (5 a 120 caracteres), senha mínima (5 caracteres), checagem de duplicidade e armazenamento seguro com `password_hash()`. Usuários já logados também usam essa tela para cadastrar outros usuários.
- **Alteração de Senha:** atualização de credenciais mediante confirmação da senha atual, repetição da nova senha e validação de tamanho mínimo.
 
### Gerenciamento de Notas (CRUD)
- **Criar (`create.php`):** cadastro de novas notas com validação de título (3 a 120 caracteres) e conteúdo obrigatório.
- **Listar (`select.php`):** exibição de todas as notas cadastradas com ID, título e prévia do texto (primeiros 50 caracteres), além dos atalhos para ver, editar e excluir cada nota.
- **Visualizar (`select_where.php`):** leitura completa de uma nota específica a partir do seu ID, preservando as quebras de linha.
- **Editar (`update.php`):** carregamento dos dados atuais da nota e atualização de título e conteúdo, com a mesma validação da criação.
- **Excluir (`delete.php`):** remoção de notas via requisição `POST` com confirmação prévia no navegador.
- **Mensagens de sucesso:** guardadas em `$_SESSION['success']` e exibidas uma única vez na listagem após criar, editar ou excluir.
 
### Segurança e Tratamento de Erros
- **Prepared Statements (PDO):** todas as consultas são parametrizadas e ficam concentradas nos repositories, prevenindo SQL Injection.
- **Escape de Saída:** sanitização de conteúdo renderizado em HTML com `htmlspecialchars()` contra XSS.
- **Validação de IDs:** o ID recebido por `GET`/`POST` é validado com `FILTER_VALIDATE_INT` e a existência da nota é conferida (`checkId`) antes de qualquer leitura, edição ou exclusão.
- **Isolamento de Credenciais:** o arquivo `config/Database.php` é ignorado pelo Git (`.gitignore`), utilizando `config/Database_copy.php` como modelo.
- **Tratamento de Falha de Conexão:** erros na conexão com o PostgreSQL são capturados em `Database::getConn()`, armazenados em sessão e exibidos em `public/error_db.php`.
 
## Arquitetura
 
O projeto separa responsabilidades em camadas simples:
 
| Camada | Pasta | Responsabilidade |
| :--- | :--- | :--- |
| **Models** | `models/` | Classes `Diary` e `Users`, que representam os dados (título/nota e usuário/hash da senha) com getters. |
| **Interfaces** | `interfaces/` | Contratos `DiaryInterface` e `UsersInterface`, que definem as operações disponíveis. |
| **Repositories** | `repositories/` | `DiaryRepository` e `UsersRepository` implementam as interfaces e executam todo o SQL via PDO. |
| **Configuração** | `config/` | Classe `Database`, que entrega a conexão PDO (`getConn()`) e inicia a sessão. |
| **Páginas** | `public/` | Raiz web: páginas PHP que validam a entrada, chamam os repositories e renderizam o HTML. |
 
## Tecnologias Utilizadas
 
- **PHP 8.0 ou superior** (extensões `pdo_pgsql` e `mbstring`)
- **PostgreSQL**
- **HTML5** *(páginas sem folha de estilos, apenas um `<style>` simples no menu do `index.php`)*
- **JavaScript** *(confirmações e alertas nativos de fluxo)*
 
## Estrutura do Projeto
 
```text
Daily-diary-management-system/
├── config/
│   ├── Database.php            # Conexão PDO (ignorado pelo Git, criado a partir do modelo)
│   └── Database_copy.php       # Modelo de configuração da conexão
├── extras/
│   └── database.md             # Diagrama ER e script SQL do banco
├── interfaces/
│   ├── Diary_Interface.php     # Contrato das operações de notas
│   └── Users_Interface.php     # Contrato das operações de usuários
├── models/
│   ├── Diary.php               # Modelo de nota
│   └── Users.php               # Modelo de usuário
├── public/                     # Raiz web (document root do servidor)
│   ├── login/
│   │   ├── cadastra_user.php   # Cadastro de usuários (inclui o primeiro acesso)
│   │   ├── change_password.php # Alteração de senha do usuário logado
│   │   ├── login.php           # Tela e lógica de autenticação
│   │   ├── logout.php          # Encerramento de sessão
│   │   └── verifica_user.php   # Verificação de sessão ativa
│   ├── create.php              # Criação de novas notas
│   ├── delete.php              # Exclusão de notas via POST
│   ├── error_db.php            # Página de erro de conexão com o banco
│   ├── index.php               # Página inicial e navegação
│   ├── select.php              # Listagem geral de notas
│   ├── select_where.php        # Visualização individual de nota
│   └── update.php              # Edição de notas existentes
├── repositories/
│   ├── Diary_Repository.php    # Acesso ao banco para notas
│   └── Users_Repository.php    # Acesso ao banco para usuários
├── .gitignore
└── README.md
```
 
## Banco de Dados
 
### Diagrama Entidade-Relacionamento
 
```mermaid
erDiagram
 
diary {
    id INT pk
    title VARCHAR(255)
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
    title VARCHAR(255) NOT NULL,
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
 
> O limite de 120 caracteres do título é aplicado pela validação em PHP; no banco o campo comporta até 255.
 
## Como Executar Localmente
 
### Pré-requisitos
- **PHP 8.0 ou superior** instalado com as extensões `pdo_pgsql` e `mbstring` habilitadas.
- **PostgreSQL** em execução.
 
### Passo a passo
 
1. **Clone o repositório:**
```bash
git clone https://github.com/LucasRetameroBortoletto/Daily-diary-management-system.git
cd Daily-diary-management-system
```
 
2. **Crie o banco de dados e as tabelas:**
   Crie um banco no PostgreSQL e execute o script SQL presente em `extras/database.md` (ou na seção acima).
 
3. **Configure a conexão com o banco:**
   Copie `config/Database_copy.php` para `config/Database.php`:
```bash
cp config/Database_copy.php config/Database.php
```
   Depois, edite o `config/Database.php` e substitua os valores de exemplo (host, nome do banco, usuário e senha) na criação do `PDO`:
```php
self::$conn = new PDO(
    "pgsql:host=SEUIPAQUI;port=5432;dbname=NOMEDODBAQUI",
    'USER',
    'PASS',
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]
);
```
 
4. **Inicie o servidor local a partir da raiz do projeto, apontando para a pasta `public`:**
   > Os links internos utilizam caminhos absolutos a partir da raiz web (`/create.php`, `/login/login.php`), portanto o servidor precisa usar `public/` como document root.
 
```bash
php -S localhost:8000 -t public
```
 
5. **Acesse no navegador:**
   Abra `http://localhost:8000`. Como ainda não há usuários, você será levado direto à tela de cadastro para criar o primeiro usuário e, em seguida, à tela de login.
 
## Rotas Principais
 
As rotas são relativas à pasta `public/`, que é a raiz web.
 
| Rota | Acesso | Descrição |
| :--- | :--- | :--- |
| `/index.php` | Autenticado* | Menu principal de navegação |
| `/login/login.php` | Público | Autenticação de usuário |
| `/login/logout.php` | Autenticado | Encerramento da sessão |
| `/login/cadastra_user.php` | Público no primeiro acesso, depois autenticado | Cadastro de novo usuário |
| `/login/change_password.php` | Autenticado | Alteração de senha |
| `/select.php` | Autenticado | Listagem de todas as notas |
| `/select_where.php?id={id}` | Autenticado | Visualização completa de uma nota |
| `/create.php` | Autenticado | Criação de nova nota |
| `/update.php?id={id}` | Autenticado | Edição de nota existente |
| `/delete.php` | Autenticado (`POST`) | Exclusão de nota |
| `/error_db.php` | Público | Página de erro de conexão com o banco |
 
*\*Se não houver nenhum usuário cadastrado, o `index.php` redireciona para o cadastro do primeiro usuário.*
 
## Limitações Conhecidas
 
Pontos ainda não implementados, registrados para evitar surpresas:
 
- **Notas compartilhadas:** a tabela `diary` não tem `user_id`, então qualquer usuário autenticado pode listar, editar e excluir as notas de todos.
- **Sem proteção CSRF:** os formulários, incluindo a exclusão via `POST`, não usam token.
- **Mensagens de erro do banco:** a mensagem da exceção do PDO é exibida na tela, o que ajuda no desenvolvimento, mas não é adequado para produção.
- **`updated_at`:** não é atualizado ao editar uma nota.
 
## Autor
 
Desenvolvido por **Lucas Retamero Bortoletto**.
 
