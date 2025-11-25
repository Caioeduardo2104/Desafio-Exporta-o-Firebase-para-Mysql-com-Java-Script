<?php
header('Content-Type: application/json');

require 'conexao.php';

// Pega o corpo da requisição (JSON enviado pelo fetch do JS)
$inputJSON = file_get_contents('php://input');
$alunos = json_decode($inputJSON, true);

if (!is_array($alunos)) {
    echo json_encode(['mensagem' => 'Dados inválidos recebidos.']);
    exit;
}

try {
    $pdo->beginTransaction();

    // Tabela exemplo: alunos (id, matricula, nome, email, id_firebase)
    $sql = "INSERT INTO alunos (matricula, nome, email, id_firebase)
            VALUES (:matricula, :nome, :email, :id_firebase)";
    $stmt = $pdo->prepare($sql);

    foreach ($alunos as $aluno) {
        $stmt->execute([
            ':matricula'   => $aluno['matricula'] ?? '',
            ':nome'        => $aluno['nome'] ?? '',
            ':email'       => $aluno['email'] ?? '',
            ':id_firebase' => $aluno['idFirebase'] ?? ''
        ]);
    }

    $pdo->commit();
    echo json_encode(['mensagem' => 'Dados do Firebase exportados para MySQL com sucesso!']);

} catch (PDOException $e) {
    $pdo->rollBack();
    echo json_encode(['mensagem' => 'Erro ao salvar no MySQL: ' . $e->getMessage()]);
}
