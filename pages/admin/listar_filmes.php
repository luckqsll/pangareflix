<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] !== 'admin') {
    header('Location: ../../index.php');
    exit;
}

require_once('../../config/db.php');
include('../../includes/header.php');
include('../../includes/navbar.php');

$stmt = $pdo->query("SELECT * FROM filmes ORDER BY nome");
$filmes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-5 text-light">
    <h2>Editar ou Excluir Filmes</h2>
    <table class="table table-dark table-striped">
        <thead>
            <tr>
                <th>Nome</th>
                <th>Ano</th>
                <th>Duração</th>
                <th>Gênero</th>
                <th>Faixa Etária</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($filmes as $filme): ?>
                <tr>
                    <td><?= htmlspecialchars($filme['nome']) ?></td>
                    <td><?= $filme['ano_lancamento'] ?></td>
                    <td><?= $filme['duracao'] ?> min</td>
                    <td><?= htmlspecialchars($filme['genero']) ?></td>
                    <td><?= $filme['faixa_etaria'] ?></td>
                    <td>
                        <a href="editar_filme.php?id=<?= $filme['id_filme'] ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="excluir_filme.php?id=<?= $filme['id_filme'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Confirma exclusão?')">Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include('../../includes/footer.php'); ?>
