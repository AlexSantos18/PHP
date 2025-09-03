<?php
session_start();
require_once 'conexao.php';

// procura o cliente pelo ID

if (!isset($_GET['id'])) {
    $_SESSION['mensagem'] = ['tipo' => 'danger', 'texto' => 'Cliente não encontrado.'];
    header('Location: index.php');
    exit;
}
// prepara a busca o cliente pelo ID no banco de dados 
$id = (int)$_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM clientes WHERE id = :id");
$stmt->execute([':id' => $id]);
$cliente = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$cliente) {
    $_SESSION['mensagem'] = ['tipo' => 'danger', 'texto' => 'Cliente não encontrado.'];
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Cliente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card">
        <div class="card-header bg-warning text-white"><h5>Editar Cliente</h5></div>
        <div class="card-body">
            <form action="atualizar.php" method="post">
                <input type="hidden" name="id" value="<?= $cliente['id'] ?>">
                <div class="mb-3"><label>Nome</label><input type="text" name="nome_cliente" class="form-control" value="<?= htmlspecialchars($cliente['nome']) ?>" required></div>
                <div class="mb-3"><label>CPF</label><input type="text" name="cpf_cliente" class="form-control" value="<?= $cliente['cpf'] ?>" required></div>
                <div class="mb-3"><label>E-mail</label><input type="email" name="email_cliente" class="form-control" value="<?= $cliente['email'] ?>" required></div>
                <div class="mb-3"><label>Data de Nasc.</label><input type="date" name="data_nascimento_cliente" class="form-control" value="<?= $cliente['data_nascimento'] ?>" required></div>
                <button type="submit" class="btn btn-primary">Atualizar</button>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
