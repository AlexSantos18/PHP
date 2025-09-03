<?php
session_start();
require_once 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dados = [
        ':nome' => $_POST['nome_cliente'],
        ':cpf' => $_POST['cpf_cliente'],
        ':email' => $_POST['email_cliente'],
        ':data' => $_POST['data_nascimento_cliente']
    ];
    try {
        $sql = "INSERT INTO clientes (nome, cpf, email, data_nascimento) VALUES (:nome, :cpf, :email, :data)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($dados);

        $_SESSION['mensagem'] = ['tipo' => 'success', 'texto' => 'Cliente cadastrado com sucesso!'];
    } catch (PDOException $e) {
        $_SESSION['mensagem'] = ['tipo' => 'danger', 'texto' => 'Erro: ' . $e->getMessage()];
    }
    
}
header('Location: index.php');
exit;
