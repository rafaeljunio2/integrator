# Integrator Shop — Catálogo de Produtos

Aplicação web de catálogo de produtos construída com PHP puro, PDO, MySQL e Docker Compose. Inclui área pública com listagem e busca de produtos, autenticação de usuários e painel administrativo completo.

---

## Tecnologias

| Camada | Tecnologia |
|---|---|
| Backend | PHP 8.2 (FPM) |
| Banco de dados | MySQL 8.0 via PDO |
| Frontend | HTML5, CSS3, JavaScript puro |
| Servidor web | Nginx (Alpine) |
| Infraestrutura | Docker + Docker Compose |

---

## Estrutura do projeto

```
integrator/
├── docker-compose.yml
├── seed.php                          # Cria admin padrão e produtos de exemplo
│
├── docker/
│   ├── php/
│   │   └── Dockerfile                # PHP 8.2-FPM com extensões PDO e GD
│   └── nginx/
│       └── nginx.conf                # Configuração do servidor web
│
├── sql/
│   └── init.sql                      # Criação das tabelas users e products
│
├── public/                           # Document root (Nginx aponta aqui)
│   ├── index.php                     # Router principal da aplicação
│   └── assets/
│       ├── css/
│       │   └── style.css             # Estilos globais (responsivo, sem frameworks)
│       ├── js/
│       │   └── main.js               # Interações do frontend
│       └── uploads/                  # Imagens de produtos (geradas em runtime)
│
└── src/
    ├── config/
    │   └── Database.php              # Conexão PDO (Singleton)
    ├── models/
    │   ├── User.php                  # Operações de usuários
    │   └── Product.php               # Operações de produtos
    ├── middleware/
    │   └── Auth.php                  # Controle de sessão e permissões
    ├── controllers/
    │   ├── AuthController.php        # Login, registro, logout
    │   ├── HomeController.php        # Landing page
    │   └── AdminController.php       # CRUD de produtos e listagem de usuários
    └── views/
        ├── layouts/
        │   ├── header.php            # Cabeçalho público
        │   ├── footer.php            # Rodapé público
        │   ├── admin_header.php      # Layout admin com sidebar
        │   └── admin_footer.php
        ├── auth/
        │   ├── login.php
        │   └── register.php
        ├── home/
        │   └── index.php             # Landing page com grid de produtos
        ├── admin/
        │   ├── dashboard.php         # Painel com estatísticas
        │   ├── products/
        │   │   ├── index.php         # Listagem de produtos
        │   │   ├── create.php        # Formulário de criação
        │   │   └── edit.php          # Formulário de edição
        │   └── users/
        │       └── index.php         # Listagem de usuários
        └── 404.php
```

---

## Pré-requisitos

- [Docker](https://docs.docker.com/get-docker/)
- [Docker Compose](https://docs.docker.com/compose/install/) v2+

---

## Como rodar

### 1. Clonar o repositório

```bash
git clone https://github.com/rafaeljunio2/integrator.git
cd integrator
```

### 2. Subir os containers

```bash
docker compose up -d --build
```

Aguarde o MySQL ficar saudável (o `app` aguarda automaticamente via `healthcheck`).

### 3. Criar o admin e produtos de exemplo

```bash
docker exec integrator_app php /var/www/html/seed.php
```

Saída esperada:

```
=== Integrator Shop - Seed Script ===

[OK]   Admin user created.
       Email: admin@integrator.com
       Senha: admin123

[OK]   Product created: Notebook Pro X15
...
=== Seed completed! ===
```

### 4. Acessar a aplicação

| URL | Descrição |
|---|---|
| http://localhost:8080 | Loja / Landing page |
| http://localhost:8080/login | Login |
| http://localhost:8080/register | Cadastro de usuário |
| http://localhost:8080/admin | Painel administrativo |

**Credenciais do admin padrão:**

```
E-mail: admin@integrator.com
Senha:  admin123
```

### 5. Parar os containers

```bash
docker compose down
```

Para remover também o volume do banco de dados:

```bash
docker compose down -v
```

---

## Funcionalidades

### Área pública

- **Landing page** com grid responsivo de produtos ativos
- **Busca** por nome e descrição em tempo real via formulário
- **Exibição** de imagem, nome, descrição, preço e estoque de cada produto
- Toast de "Adicionar ao carrinho" (demonstração de interação JS)

### Autenticação

- **Cadastro** de usuários com validação de e-mail, senha mínima de 6 caracteres e confirmação de senha
- **Login** com verificação de hash bcrypt
- **Logout** com destruição segura de sessão
- **Controle de permissões**: roles `user` e `admin`
- Regeneração de ID de sessão no login (prevenção de session fixation)

### Painel Administrativo (somente admin)

| Seção | Ações |
|---|---|
| Dashboard | Exibe total de produtos, produtos ativos e total de usuários |
| Produtos | Listar, criar, editar e excluir produtos |
| Usuários | Listar todos os usuários cadastrados com suas permissões |

**Gerenciamento de produtos:**
- Campos: nome, descrição, preço, estoque, imagem e status (ativo/inativo)
- Upload de imagem com validação de tipo (JPEG, PNG, GIF, WebP) e tamanho (máx. 5 MB)
- Verificação de MIME real via `finfo` (não apenas extensão)
- Substituição e exclusão automática de imagem ao editar ou deletar

---

## Rotas da aplicação

| Método | Rota | Descrição | Acesso |
|---|---|---|---|
| GET | `/` | Landing page | Público |
| GET | `/login` | Tela de login | Público |
| POST | `/login` | Processar login | Público |
| GET | `/register` | Tela de cadastro | Público |
| POST | `/register` | Processar cadastro | Público |
| GET | `/logout` | Encerrar sessão | Autenticado |
| GET | `/admin` | Dashboard | Admin |
| GET | `/admin/products` | Listar produtos | Admin |
| GET | `/admin/products/create` | Formulário de criação | Admin |
| POST | `/admin/products/create` | Salvar novo produto | Admin |
| GET | `/admin/products/edit/{id}` | Formulário de edição | Admin |
| POST | `/admin/products/edit/{id}` | Salvar alterações | Admin |
| POST | `/admin/products/delete/{id}` | Excluir produto | Admin |
| GET | `/admin/users` | Listar usuários | Admin |

---

## Variáveis de ambiente

Definidas no `docker-compose.yml` e lidas pelo `src/config/Database.php`:

| Variável | Padrão | Descrição |
|---|---|---|
| `DB_HOST` | `db` | Host do MySQL |
| `DB_NAME` | `integrator` | Nome do banco |
| `DB_USER` | `integrator` | Usuário do banco |
| `DB_PASSWORD` | `integrator` | Senha do banco |
| `APP_ENV` | — | Defina `development` para ver stack traces detalhados |

---

## Banco de dados

### Tabela `users`

| Coluna | Tipo | Descrição |
|---|---|---|
| id | INT PK | Identificador |
| name | VARCHAR(255) | Nome completo |
| email | VARCHAR(255) UNIQUE | E-mail |
| password | VARCHAR(255) | Hash bcrypt |
| role | ENUM('user','admin') | Permissão |
| created_at | TIMESTAMP | Data de cadastro |

### Tabela `products`

| Coluna | Tipo | Descrição |
|---|---|---|
| id | INT PK | Identificador |
| name | VARCHAR(255) | Nome do produto |
| description | TEXT | Descrição |
| price | DECIMAL(10,2) | Preço |
| image | VARCHAR(255) | Nome do arquivo de imagem |
| stock | INT | Quantidade em estoque |
| active | TINYINT(1) | 1 = ativo, 0 = inativo |
| created_at | TIMESTAMP | Data de cadastro |
