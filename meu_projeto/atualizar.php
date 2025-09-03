<?php
session_start();
require_once 'conexao.php';

// Verificação de dados 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dados = [
        ':nome' => $_POST['nome_cliente'],
        ':cpf' => $_POST['cpf_cliente'],
        ':email' => $_POST['email_cliente'],
        ':data' => $_POST['data_nascimento_cliente'],
        ':id' => $_POST['id']
    ];

    // tratamento de erros e instancia de PDO
    try {
        $stmt = $pdo->prepare("UPDATE clientes SET nome = :nome, cpf = :cpf, email = :email, data_nascimento = :data WHERE id = :id");
        $stmt->execute($dados);
        $_SESSION['mensagem'] = ['tipo' => 'success', 'texto' => 'Cliente atualizado com sucesso!'];
    } catch (PDOException $e) {
        $_SESSION['mensagem'] = ['tipo' => 'danger', 'texto' => 'Erro ao atualizar: ' . $e->getMessage()];
    }
}
header('Location: index.php');
exit;
