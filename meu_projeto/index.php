<?php
session_start();
require_once 'conexao.php';

// Paginação
$porPagina = 5;
$pagina = isset($_GET['pagina']) ? (int) $_GET['pagina'] : 1;
$inicio = ($pagina - 1) * $porPagina;

// Dados
$total = $pdo->query("SELECT COUNT(*) FROM clientes")->fetchColumn();
$totalPaginas = ceil($total / $porPagina);

// instancia a consulta dos dados no banco

$stmt = $pdo->prepare("SELECT * FROM clientes ORDER BY id DESC LIMIT :inicio, :qtd");
$stmt->bindValue(':inicio', $inicio, PDO::PARAM_INT);
$stmt->bindValue(':qtd', $porPagina, PDO::PARAM_INT);
$stmt->execute();
$clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciamento de Clientes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">

    <?php if (isset($_SESSION['mensagem'])): ?>
        <div class="alert alert-<?php echo $_SESSION['mensagem']['tipo']; ?> alert-dismissible fade show" role="alert">
            <?php echo $_SESSION['mensagem']['texto']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
        <?php unset($_SESSION['mensagem']); ?>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5>Cadastro de Clientes</h5>
        </div>
        <div class="card-body">
            <form action="processa.php" method="post" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nome</label>
                    <input type="text" name="nome_cliente" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">CPF</label>
                    <input type="text" name="cpf_cliente" class="form-control" minlength="11" maxlength="11" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">E-mail</label>
                    <input type="email" name="email_cliente" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Data de Nascimento</label>
                    <input type="date" name="data_nascimento_cliente" class="form-control" required>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-success">Salvar</button>
                </div>
            </form>
        </div>
    </div>

    <h5>Lista de Clientes</h5>
    <table class="table table-striped table-bordered">
        <thead class="table-light">
            <tr>
                <th>ID</th><th>Nome</th><th>CPF</th><th>E-mail</th><th>Data Nasc.</th><th>Ações</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($clientes as $c): ?>
            <tr>
                <td><?= $c['id'] ?></td>
                <td><?= htmlspecialchars($c['nome']) ?></td>
                <td><?= $c['cpf'] ?></td>
                <td><?= $c['email'] ?></td>
                <td><?= date('d/m/Y', strtotime($c['data_nascimento'])) ?></td>
                <td>
                    <a href="editar.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#modalDel<?= $c['id'] ?>">Excluir</button>

                    <!-- Modal de confirmação -->
                    <div class="modal fade" id="modalDel<?= $c['id'] ?>" tabindex="-1" aria-hidden="true">
                      <div class="modal-dialog"><div class="modal-content">
                        <form action="excluir.php" method="post">
                          <input type="hidden" name="id" value="<?= $c['id'] ?>">
                          <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title">Confirmar Exclusão</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                          </div>
                          <div class="modal-body">
                            Excluir <strong><?= htmlspecialchars($c['nome']) ?></strong>?
                          </div>
                          <div class="modal-footer">
                            <button type="submit" class="btn btn-danger">Sim, excluir</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                          </div>
                        </form>
                      </div></div>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Paginação -->
    <nav><ul class="pagination justify-content-center">
        <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
            <li class="page-item <?= ($i == $pagina) ? 'active' : '' ?>">
                <a class="page-link" href="?pagina=<?= $i ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>
    </ul></nav>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
