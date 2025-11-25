<?php
$host = 'localhost';       // Host do MySQL
$dbname = 'sistema_escola'; // Nome do banco de dados
$user = 'root';            // Usuário do MySQL
$pass = '';                // Senha do MySQL

try {
    $pdo = new PDO("mysql:host=$host;port=3307;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}
