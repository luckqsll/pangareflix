<?php
session_start();
include('../../includes/header.php');
include('../../includes/navbar.php');
require_once('../../config/db.php');
require_once('../../controllers/ComentarioController.php');

$comentarioCtrl = new ComentarioController($pdo);
$baseUrl = 'https://image.tmdb.org/t/p/w500'; // CDN TMDb para imagens

// Pegar o id do filme pela URL e validar
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: filmes.php');
    exit;
}

// Buscar filme no banco pelo id
$stmt = $pdo->prepare("SELECT * FROM filmes WHERE id_filme = ?");
$stmt->execute([$id]);
$filme = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$filme) {
    echo '<div class="container mt-5 text-light">';
    echo '<h2 class="text-danger">Filme não encontrado.</h2>';
    echo '<a href="filmes.php" class="btn btn-danger mt-3">Voltar ao Catálogo</a>';
    echo '</div>';
    include('../includes/footer.php');
    exit;
}

// Preparar URL da imagem (incluindo fallback para poster_path TMDb)
$imagem = '';
if (!empty($filme['imagem'])) {
    if (filter_var($filme['imagem'], FILTER_VALIDATE_URL)) {
        $imagem = $filme['imagem'];
    } elseif (file_exists(__DIR__ . "/../assets/img/" . $filme['imagem'])) {
        $imagem = "/pangareflix/assets/img/" . $filme['imagem'];
    } else {
        // Tenta como caminho TMDb (exemplo: /abc123.jpg)
        $imagem = $baseUrl . $filme['imagem'];
    }
} elseif (!empty($filme['poster_path'])) {
    // Usa poster_path da TMDb se disponível
    $imagem = $baseUrl . $filme['poster_path'];
} else {
    $imagem = "/pangareflix/assets/img/default.jpg";
}

// Descrição segura
$descricao = $filme['descricao'] ?: "Descrição não disponível.";

// Processar novo comentário
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comentario']) && isset($_SESSION['usuario'])) {
    $comentario = trim($_POST['comentario']);
    if ($comentario) {
        $id_usuario = $_SESSION['usuario']['id_usuario']; // Pega o id do usuário logado
        $comentarioCtrl->adicionar($filme['id_filme'], $id_usuario, $comentario);
        header("Location: filme.php?id=" . $filme['id_filme']);
        exit;
    }
}

// Buscar comentários
$comentarios = $comentarioCtrl->listarPorFilme($filme['id_filme']);
?>

<div class="container mt-5 text-light">
    <div class="row">
        <div class="col-md-4 text-center">
            <img src="<?= htmlspecialchars($imagem) ?>" alt="<?= htmlspecialchars($filme['nome']) ?>" class="img-fluid rounded shadow">
        </div>
        <div class="col-md-8">
            <h1 class="text-danger"><?= htmlspecialchars($filme['nome']) ?></h1>
            <p><strong>Ano:</strong> <?= htmlspecialchars($filme['ano_lancamento']) ?></p>
            <p><strong>Duração:</strong> <?= htmlspecialchars($filme['duracao']) ?> minutos</p>
            <p><strong>Gênero:</strong> <?= htmlspecialchars($filme['genero']) ?></p>
            <p><strong>Faixa Etária:</strong> <?= htmlspecialchars($filme['faixa_etaria']) ?> anos</p>
            <hr class="bg-danger">
            <h4>Sinopse</h4>
            <p><?= nl2br(htmlspecialchars($descricao)) ?></p>
            <a href="filmes.php" class="btn btn-danger mt-3">Voltar ao Catálogo</a>
        </div>
    </div>

    <!-- Comentários -->
    <div class="mt-5">
        <h4 class="text-danger">Comentários</h4>

        <?php if ($comentarios): ?>
            <ul class="list-group mb-4">
                <?php foreach ($comentarios as $comentario): ?>
                    <li class="list-group-item bg-dark text-light border border-secondary">
                        <strong>Usuário #<?= htmlspecialchars($comentario['id_usuario']) ?>:</strong>
                        <p><?= nl2br(htmlspecialchars($comentario['comentario'])) ?></p>
                        <small class="text-muted"><?= htmlspecialchars($comentario['data_comentario']) ?></small>
                        <?php if (isset($_SESSION['usuario']) && $_SESSION['usuario']['tipo'] === 'admin'): ?>
                            <a href="/pangareflix/pages/admin/excluir_comentario.php?id=<?= $comentario['id_comentario'] ?>"
                               onclick="return confirm('Confirma exclusão?')"
                               class="btn btn-sm btn-danger float-end">Excluir</a>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="text-muted">Nenhum comentário ainda.</p>
        <?php endif; ?>

        <!-- Formulário de comentário -->
        <?php if (isset($_SESSION['usuario'])): ?>
            <form method="POST" class="mt-4">
                <div class="mb-3">
                    <textarea name="comentario" class="form-control" rows="3" placeholder="Deixe seu comentário..." required></textarea>
                </div>
                <button class="btn btn-danger">Enviar Comentário</button>
            </form>
        <?php else: ?>
            <p class="text-muted">Faça login para comentar.</p>
        <?php endif; ?>
    </div>
</div>

<?php include('../includes/footer.php'); ?>
