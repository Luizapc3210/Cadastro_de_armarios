# Sistema de Cadastro de Armários - IFRS Campus Farroupilha

Este projeto é um sistema web básico de cadastro e gerenciamento de armários para alunos do IFRS Campus Farroupilha, desenvolvido com HTML, CSS (Bootstrap), JavaScript, PHP e MySQL.

# Requisitos

*   Servidor Web (Apache, Nginx, etc.)
*   PHP 7.4+
*   MySQL/MariaDB
*   Extensões PHP: `pdo_mysql`, `gd` (para FPDF)


# 1. Configuração do Banco de Dados

1.Banco de dados MySQL chamado `armarios_ifrs`.
2.Importar o arquivo `database/database.sql` para criar as tabelas e inserir os dados iniciais (usuário admin e armários de exemplo).

# Conexão com MySQL Workbench

Para conectar o banco de dados ao MySQL Workbench, utilize as seguintes informações (padrão para ambientes de desenvolvimento local como XAMPP/WAMP):

*   **Hostname:** `127.0.0.1` ou `localhost`
*   **Port:** `3306` (Padrão)
*   **Username:** `root`
*   **Password:** (Vazio, se não configurado)
*   **Default Schema:** `armarios_ifrs`

**Workbench:**

1.  Clique no ícone **+** ao lado de **MySQL Connections**.
2.  Preencha o campo **Connection Name** (ex: `IFRS Armários`).
3.  Mantenha **Hostname** como `127.0.0.1` e **Port** como `3306`.
4.  Preencha **Username** como `root`.
5.  Clique em **Store in Vault...** para salvar a senha (deixe em branco se não houver senha).
6.  Clique em **Test Connection** para verificar a conexão.
7.  Após conectar, você pode visualizar e gerenciar o schema `armarios_ifrs`.

# 2. Configuração do PHP

1.  Edite o arquivo `config/config.php` e ajuste as credenciais do banco de dados, se necessário:

    ```php
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'armarios_ifrs');
    define('DB_USER', 'root'); 
    define('DB_PASS', '');     
    ```

2.  Coloque a pasta `armarios_ifrs` no diretório raiz do seu servidor web (ex: `htdocs` do XAMPP).

# Acesso ao Sistema

1.  Acesse o sistema pelo seu navegador: `http://localhost:8000/`;
2.  **Login de Administrador:**
    *   **E-mail:** `admin@ifrs.edu.br`
    *   **Senha:** `admin123`

# Funcionalidades Implementadas

*   **Autenticação:** Login e Logout com hash de senha.
*   **CRUD de Armários:** Criação, Leitura (listagem), Edição e Exclusão de armários.
*   **Validação:** Validação básica de formulário (front-end e back-end).
*   **Relatórios:** Geração de lista de armários em formato PDF (usando FPDF).
*   **Segurança:** Uso de Prepared Statements (via PDO) para prevenção de SQL Injection e sanitização de dados de entrada.
