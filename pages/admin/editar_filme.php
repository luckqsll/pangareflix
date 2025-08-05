<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] !== 'admin') {
    header('Location: ../../index.php');
    exit;
}

require_once('../../config/db.php');

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: filmes.php');
    exit;
}

// Buscar dados do filme para preencher o formulário
$stmt = $pdo->prepare("SELECT * FROM filmes WHERE id_filme = ?");
$stmt->execute([$id]);
$filme = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$filme) {
    header('Location: filmes.php');
    exit;
}

$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome']);
    $ano_lancamento = (int) $_POST['ano_lancamento'];
    $duracao = (int) $_POST['duracao'];
    $genero = trim($_POST['genero']);
    $faixa_etaria = (int) $_POST['faixa_etaria'];
    $descricao = trim($_POST['descricao']);
    $imagem = $filme['imagem'];

    // Upload de nova imagem se houver
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === 0) {
        $ext = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));
        $extensoesPermitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (in_array($ext, $extensoesPermitidas)) {
            $nomeImagem = uniqid() . '.' . $ext;
            $destino = '../../assets/img/' . $nomeImagem;
            if (move_uploaded_file($_FILES['imagem']['tmp_name'], $destino)) {
                // Apagar imagem antiga (opcional)
                if ($imagem && file_exists('../../assets/img/' . $imagem)) {
                    unlink('../../assets/img/' . $imagem);
                }
                $imagem = $nomeImagem;
            } else {
                $erro = "Falha no upload da imagem.";
            }
        } else {
            $erro = "Formato de imagem inválido. Use JPG, PNG, GIF ou WEBP.";
        }
    }

    if (!$erro) {
        $stmt = $pdo->prepare("UPDATE filmes SET nome=?, ano_lancamento=?, duracao=?, genero=?, faixa_etaria=?, descricao=?, imagem=? WHERE id_filme=?");
        if ($stmt->execute([$nome, $ano_lancamento, $duracao, $genero, $faixa_etaria, $descricao, $imagem, $id])) {
            header('Location: filmes.php');
            exit;
        } else {
            $erro = "Erro ao atualizar filme.";
        }
    }
}

include('../../includes/header.php');
include('../../includes/navbar.php');
?>

<div class="container mt-5">
    <h2 class="text-danger mb-4">Editar Filme</h2>

    <?php if ($erro): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="bg-dark p-4 rounded shadow w-75 mx-auto border border-danger">
        <div class="mb-3">
            <label class="form-label">Nome</label>
            <input type="text" name="nome" class="form-control" required value="<?= htmlspecialchars($filme['nome']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Ano de Lançamento</label>
            <input type="number" name="ano_lancamento" min="1900" max="<?= date('Y') ?>" class="form-control" required value="<?= $filme['ano_lancamento'] ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Duração (em minutos)</label>
            <input type="number" name="duracao" min="1" class="form-control" required value="<?= $filme['duracao'] ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Gênero</label>
            <input type="text" name="genero" class="form-control" required value="<?= htmlspecialchars($filme['genero']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Faixa Etária</label>
            <input type="number" name="faixa_etaria" min="0" max="18" class="form-control" required value="<?= $filme['faixa_etaria'] ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Descrição</label>
            <textarea name="descricao" class="form-control" rows="3"><?= htmlspecialchars($filme['descricao']) ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Imagem atual</label><br>
            <?php if ($filme['imagem']): ?>
                <img src="/pangareflix/assets/img/<?= htmlspecialchars($filme['imagem']) ?>" alt="Imagem do filme" style="max-width: 200px; border-radius: 10px;">
            <?php else: ?>
                <p>Sem imagem</p>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label class="form-label">Substituir imagem</label>
            <input type="file" name="imagem" class="form-control" accept="image/*">
        </div>

        <button type="submit" class="btn btn-danger w-100">Atualizar Filme</button>
    </form>
</div>

<?php include('../../includes/footer.php'); ?>
