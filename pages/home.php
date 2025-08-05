<?php
include('../includes/header.php');
include('../includes/navbar.php');
require_once('../config/db.php');

$baseUrl = 'https://image.tmdb.org/t/p/w500'; // CDN TMDb para imagens

// Busca os filmes (limite 10 para carrossel)
$stmt = $pdo->prepare("SELECT * FROM filmes ORDER BY id_filme DESC LIMIT 10");
$stmt->execute();
$filmesDestaque = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Busca todos os filmes para catálogo abaixo (pode limitar se quiser)
$stmtCat = $pdo->prepare("SELECT * FROM filmes ORDER BY nome");
$stmtCat->execute();
$filmesCatalogo = $stmtCat->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-5">
    <!-- Barra de Pesquisa -->
    <form method="GET" action="filmes.php" class="d-flex justify-content-center mb-4">
        <input type="text" name="busca" class="form-control w-50 me-2" placeholder="Pesquise um filme...">
        <button type="submit" class="btn btn-danger">Buscar</button>
    </form>

    <h2 class="mb-4 text-danger text-center">Em Destaque no PangaréFlix</h2>

    <div id="carouselFilmes" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <?php foreach ($filmesDestaque as $index => $filme): ?>
                <button type="button" data-bs-target="#carouselFilmes" data-bs-slide-to="<?= $index ?>"
                    class="<?= $index === 0 ? 'active' : '' ?>" aria-current="<?= $index === 0 ? 'true' : 'false' ?>"
                    aria-label="Slide <?= $index + 1 ?>"></button>
            <?php endforeach; ?>
        </div>

        <div class="carousel-inner">
            <?php foreach ($filmesDestaque as $index => $filme): 
                if ($filme['imagem'] && file_exists(__DIR__ . "/../assets/img/{$filme['imagem']}")) {
                    $imagem = "/pangareflix/assets/img/{$filme['imagem']}";
                } elseif ($filme['poster_path']) {
                    $imagem = $baseUrl . $filme['poster_path'];
                } else {
                    $imagem = "/pangareflix/assets/img/default.jpg";
                }
                $descricao = strlen($filme['descricao']) > 200 
                    ? substr($filme['descricao'], 0, 200) . '...' 
                    : $filme['descricao'];
            ?>
                <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                    <div class="row justify-content-center align-items-center">
                        <div class="col-md-6 text-center">
                            <img src="<?= $imagem ?>"
                                 class="d-block w-75 rounded shadow" alt="<?= htmlspecialchars($filme['nome']) ?>">
                        </div>
                        <div class="col-md-6">
                            <h3 class="text-light"><?= htmlspecialchars($filme['nome']) ?></h3>
                            <p class="text-muted">Gênero: <?= htmlspecialchars($filme['genero']) ?></p>
                            <p class="text-light"><?= htmlspecialchars($descricao) ?></p>
                            <a href="filme.php?id=<?= $filme['id_filme'] ?>" class="btn btn-danger mt-3">Ver Detalhes</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#carouselFilmes" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Anterior</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselFilmes" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Próximo</span>
        </button>
    </div>
</div>

<!-- Catálogo de filmes -->
<div class="container mt-5">
    <h2 class="mb-4 text-danger text-center">Catálogo de Filmes</h2>
    <div class="row row-cols-2 row-cols-md-4 g-4">
        <?php foreach ($filmesCatalogo as $filme): 
            if ($filme['imagem'] && file_exists(__DIR__ . "/../assets/img/{$filme['imagem']}")) {
                $imagem = "/pangareflix/assets/img/{$filme['imagem']}";
            } elseif ($filme['poster_path']) {
                $imagem = $baseUrl . $filme['poster_path'];
            } else {
                $imagem = "/pangareflix/assets/img/default.jpg";
            }
        ?>
            <div class="col">
                <div class="card bg-dark text-light h-100 shadow">
                    <img src="<?= $imagem ?>" class="card-img-top rounded" alt="<?= htmlspecialchars($filme['nome']) ?>">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?= htmlspecialchars($filme['nome']) ?></h5>
                        <p class="card-text small text-muted">Gênero: <?= htmlspecialchars($filme['genero']) ?></p>
                        <a href="filme.php?id=<?= $filme['id_filme'] ?>" class="btn btn-danger mt-auto">Ver Detalhes</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include('../includes/footer.php'); ?>
