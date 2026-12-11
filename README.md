# Daily Diary Management System

Sistema web para gerenciamento de diário pessoal desenvolvido em **PHP puro (PDO)** com **PostgreSQL**, organizado no padrão **MVC** com um roteador próprio (*front controller*). Conta com autenticação, controle de sessão e CRUD completo de notas, sem bibliotecas externas e sem Composer.

> **Evolução do projeto:** a versão procedural original foi refatorada para POO (branch `refatoração/POO`, com *models*, *interfaces* e *repositories*) e, depois, para **MVC** (branch `refatoração/MVC`, hoje igual à `main`).

## Funcionalidades

### Autenticação e Usuário
- **Login e Logout:** autenticação via sessão PHP (`$_SESSION['user_info']`) com `password_verify()`. Em caso de falha, a mensagem é genérica ("Usuário ou senha incorretos"), sem indicar qual dos campos errou.
- **Proteção de Rotas:** a classe `Auth` (`core/Auth.php`) é consultada pelo `Core` a cada requisição. Sem sessão ativa, só as rotas públicas (login, cadastro, logout e páginas de erro) são liberadas; qualquer outra redireciona para `/user/login`.
- **Fluxo de Primeiro Acesso:** se não houver nenhum usuário no banco, o login redireciona para `/user/cadastraUser`. Depois de criar a conta, o usuário é levado ao login.
- **Sistema de usuário único:** o cadastro só fica disponível enquanto a tabela `users` está vazia. Com um usuário já cadastrado, `/user/cadastraUser` redireciona para o login.
- **Cadastro:** nome de usuário de 5 a 120 caracteres, senha com no mínimo 5 caracteres e armazenamento com `password_hash()`.
- **Alteração de Senha:** exige a senha atual, a repetição da nova senha e o tamanho mínimo.
- **Alteração de Nome de Usuário:** exige o usuário atual e a repetição do novo nome (5 a 120 caracteres); a sessão é atualizada junto com o banco.

### Gerenciamento de Notas (CRUD)
- **Criar (`/notas/criar`):** validação de título (3 a 120 caracteres) e conteúdo obrigatório.
- **Listar (`/notas/exibirNotas`):** todas as notas com ID, data da última atualização, título e prévia do texto (50 caracteres), ordenadas da mais recente para a mais antiga (`updated_at DESC`), com atalhos para ver, editar e excluir.
- **Visualizar (`/notas/verNota/{id}`):** leitura completa da nota, preservando as quebras de linha (`nl2br`).
- **Editar (`/notas/editar/{id}`):** carrega os dados atuais da nota e atualiza título, conteúdo e o campo `updated_at`, com a mesma validação da criação.
- **Excluir (`/notas/excluir`):** remoção via `POST`, com confirmação prévia no navegador. Não tem tela própria: só é acessada pela listagem.
- **Mensagens de sucesso:** guardadas em `$_SESSION['success']` e exibidas uma única vez (na listagem, na home ou no login) antes de serem removidas da sessão.

### Segurança e Tratamento de Erros
- **Prepared Statements (PDO):** todas as consultas são parametrizadas e ficam concentradas nos *models*, prevenindo SQL Injection.
- **Escape de Saída:** conteúdo renderizado nas views passa por `htmlspecialchars()` contra XSS (veja as exceções em [Limitações Conhecidas](#limitações-conhecidas)).
- **Validação de IDs:** o ID recebido pela URL ou por `POST` é validado com `FILTER_VALIDATE_INT`, e a existência da nota é conferida antes de editar, visualizar ou excluir.
- **Isolamento de Credenciais:** `config/Database.php` é ignorado pelo Git (`.gitignore`); o repositório traz `config/Database copy.php` como modelo.
- **Conexão como Singleton:** `Database::getConexao()` cria a conexão PDO uma única vez por requisição e a reaproveita em todos os models.
- **Falha de Conexão:** exceções de conexão são capturadas em `Database::getConexao()`, guardadas em `$_SESSION['errorDb']` e exibidas em `/error/errorDb`. O login também trata `PDOException` e redireciona para essa mesma página.
- **URL inexistente:** controller ou método que não existem levam para `/error/errorUrl`, com link de volta para a home (ou para o login, se não houver sessão).

## Arquitetura

O projeto separa responsabilidades em camadas simples:

| Camada | Pasta | Responsabilidade |
| :--- | :--- | :--- |
| **Models** | `app/models/` | `Notes` e `User`: executam todo o SQL via PDO e devolvem os dados. |
| **Views** | `app/views/` | Telas em HTML/PHP, carregadas dentro do `template.php`. Organizadas por assunto (`notas/`, `user/`, `errors/`). |
| **Controllers** | `app/controllers/` | `homeController`, `notasController`, `userController` e `errorController`: validam a entrada, chamam os models e escolhem a view. |
| **Core** | `core/` | `Core` (roteador), `Controller` (classe base) e `Auth` (controle de acesso). |
| **Configuração** | `config/` | Classe `Database`, que entrega a conexão PDO. |
| **Entrada** | `public/` e `router.php` | `public/index.php` inicia a sessão, registra o autoload e instancia o `Core`; `router.php` adapta as URLs para o servidor embutido do PHP. |

### Fluxo de uma requisição

```mermaid
flowchart LR
    A[Navegador] --> B[router.php]
    B --> C[public/index.php]
    C --> D[autoload.php]
    C --> E[Core]
    E --> F{Auth::verifyUser}
    F -- não autorizado --> G[/user/login/]
    F -- autorizado --> H[Controller]
    H --> I[Model]
    I --> J[(PostgreSQL)]
    H --> K[template.php + View]
    K --> A
```

1. `router.php` entrega arquivos estáticos (CSS, imagens) direto e, para qualquer outra URL, transforma o caminho em `$_GET['pag']` (papel que o `.htaccess` faria no Apache).
2. `public/index.php` inicia a sessão, carrega o `autoload.php` e instancia o `Core`.
3. O `Core` interpreta a URL no formato `/{controller}/{método}/{parâmetros...}`. Por exemplo, `/notas/editar/3` chama `notasController->editar(3)`.
4. Se o controller ou o método não existirem, o `Core` troca a rota por `errorController->errorUrl()`.
5. O `Auth` decide se a rota pode ser acessada. Na raiz (`/`), o usuário logado vai para `home/index` e o deslogado para `user/login`.
6. O controller chama o model e usa `carregarTemplate()` para montar o `template.php` com a view escolhida; as chaves do array de dados viram variáveis dentro da view (`extract`).

> O `autoload.php` usa `spl_autoload_register` para carregar classes de `app/controllers/`, `core/` e `app/models/`, então não há `require` espalhado pelo código.

## Tecnologias Utilizadas

- **PHP 8.0 ou superior** (extensões `pdo_pgsql` e `mbstring`)
- **PostgreSQL**
- **HTML5** *(páginas sem folha de estilos, exceto a home, que usa `styles/home.css` apenas para o menu)*
- **JavaScript** *(confirmações e alertas nativos de fluxo)*

## Estrutura do Projeto

```text
Daily-diary-management-system/
├── app/
│   ├── controllers/
│   │   ├── errorController.php     # Páginas de erro (banco e URL)
│   │   ├── homeController.php      # Tela inicial após o login
│   │   ├── notasController.php     # CRUD de notas
│   │   └── userController.php      # Login, logout, cadastro, alteração de senha e usuário
│   ├── models/
│   │   ├── Notes.php               # SQL das notas
│   │   └── User.php                # SQL dos usuários
│   └── views/
│       ├── errors/                 # errorDb.php, errorUrl.php
│       ├── notas/                  # createNote.php, editar.php, exibirNotas.php, verNota.php
│       ├── user/                   # alterarSenha.php, alterarUsuario.php, cadastraUser.php, login.php, logout.php
│       ├── home.php                # Menu principal
│       └── template.php            # Layout que envolve as views
├── config/
│   ├── Database.php                # Conexão PDO (ignorado pelo Git, criado a partir do modelo)
│   └── Database copy.php           # Modelo de configuração da conexão
├── core/
│   ├── Auth.php                    # Controle de acesso (rotas públicas x autenticadas)
│   ├── Controller.php              # Classe base dos controllers
│   └── Core.php                    # Roteador: interpreta a URL e chama controller/método
├── extras/
│   └── docs.md                     # Anotações sobre as rotas
├── public/
│   └── index.php                   # Ponto de entrada da aplicação
├── styles/
│   └── home.css                    # Estilo do menu da home
├── .gitignore
├── .htaccess                       # Regras de reescrita comentadas (o roteamento é feito pelo router.php)
├── autoload.php                    # Carregamento automático de classes
├── router.php                      # Roteador do servidor embutido do PHP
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

> O limite de 120 caracteres do título e do nome de usuário é aplicado pela validação em PHP; no banco os campos comportam até 255.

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
   Crie um banco no PostgreSQL e execute o script SQL da seção [Banco de Dados](#banco-de-dados).

3. **Configure a conexão com o banco:**
   Copie `config/Database copy.php` para `config/Database.php`:
```bash
cp "config/Database copy.php" config/Database.php
```
   Depois, edite o `config/Database.php` e preencha as variáveis de conexão no método `getConexao()`:
```php
$dbname = 'NOMEDODBAQUI';
$user   = 'USER';
$pass   = 'PASS';
$host   = 'SEUIPAQUI';
```
   A porta usada é a `5432` (padrão do PostgreSQL); para outra porta, altere a string de conexão logo abaixo dessas variáveis.

4. **Inicie o servidor embutido a partir da raiz do projeto, usando o `router.php`:**
   > Execute o comando **dentro da pasta do projeto**: o autoload e o carregamento das views usam caminhos relativos à raiz. As rotas (`/notas/criar`, `/user/login`...) só funcionam com o `router.php`, que faz o papel de reescrita de URL.

```bash
php -S localhost:8000 router.php
```

5. **Acesse no navegador:**
   Abra `http://localhost:8000`. Como ainda não há usuários, você será levado direto à tela de cadastro para criar o primeiro (e único) usuário e, em seguida, à tela de login.

## Rotas Principais

As rotas seguem o padrão `/{controller}/{método}/{parâmetros}`, onde o controller `notas` corresponde à classe `notasController`.

| Rota | Acesso | Descrição |
| :--- | :--- | :--- |
| `/` | Público | Redireciona: logado vai para `/home/index`, deslogado para `/user/login` |
| `/home/index` | Autenticado | Menu principal de navegação |
| `/user/login` | Público | Autenticação (redireciona ao cadastro se não houver usuário) |
| `/user/cadastraUser` | Público, só enquanto não existir usuário | Cadastro do primeiro usuário |
| `/user/logout` | Público | Encerramento da sessão |
| `/user/alterarSenha` | Autenticado | Alteração de senha |
| `/user/alterarUsuario` | Autenticado | Alteração do nome de usuário |
| `/notas/exibirNotas` | Autenticado | Listagem de todas as notas |
| `/notas/verNota/{id}` | Autenticado | Visualização completa de uma nota |
| `/notas/criar` | Autenticado | Criação de nova nota |
| `/notas/editar/{id}` | Autenticado | Edição de nota existente |
| `/notas/excluir` | Autenticado (`POST`) | Exclusão de nota |
| `/error/errorDb` | Público | Erro de conexão com o banco (só abre se houver erro na sessão) |
| `/error/errorUrl` | Público | Página para caminhos inexistentes |

## Limitações Conhecidas

Pontos ainda não implementados, registrados :

- **Usuário único:** o sistema comporta apenas um usuário, e a tabela `diary` não tem `user_id`.
- **Sem proteção CSRF:** os formulários, incluindo a exclusão via `POST`, não usam token.

## Autor

Desenvolvido por **Lucas Retamero Bortoletto**.
