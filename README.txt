# Projeto CRUD Firebase -> MySQL

Arquivos deste projeto:

- form.html  — página de cadastro de alunos (Firebase + botão de exportação)
- crud.js    — lógica do CRUD com Firestore e exportação para MySQL
- conexao.php — conexão com o banco MySQL via PDO
- exportar.php — recebe os dados do Firebase (via JS) e grava na tabela `alunos`
- modelo.txt — modelo gerado pelo Firebase com o firebaseConfig original

-Como usar

1. Instale e inicie o XAMPP (Apache + MySQL).
2. Copie a pasta `projeto_crud2` para dentro da pasta `htdocs` do XAMPP:

   - Windows: `C:\xampp\htdocs\projeto_crud2`

3. No MySQL (phpMyAdmin), crie o banco e a tabela:

```sql
CREATE DATABASE IF NOT EXISTS sistema_escola;
USE sistema_escola;

CREATE TABLE alunos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    matricula VARCHAR(50) NOT NULL,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    id_firebase VARCHAR(100)
);
```

4. Acesse no navegador:

   - `http://localhost/projeto_crud2/form.html`

5. Cadastre alguns alunos normalmente (os dados vão para o Firebase).
6. Clique no botão **"Exportar Firebase → MySQL"** para enviar os dados para o banco `sistema_escola` (tabela `alunos`).

Se precisar mudar o nome do banco, usuário ou senha do MySQL, edite o arquivo `conexao.php`.
