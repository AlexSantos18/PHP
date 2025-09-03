<?php
session_start();
require_once 'conexao.php';


// verifica se o método é POST e se o ID do cliente está presente

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = (int)$_POST['id'];
    // prepara a exclusão do cliente no banco de dados
    try {
        $stmt = $pdo->prepare("DELETE FROM clientes WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $_SESSION['mensagem'] = ['tipo' => 'success', 'texto' => 'Cliente excluído com sucesso!'];
    } catch (PDOException $e) {
        $_SESSION['mensagem'] = ['tipo' => 'danger', 'texto' => 'Erro ao excluir cliente: ' . $e->getMessage()];
    }
}
header('Location: index.php');
exit;
