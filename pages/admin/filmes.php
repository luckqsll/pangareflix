<?php
include('../../includes/header.php');
include('../../includes/navbar.php');
require_once('../../controllers/FilmeController.php');
$baseUrl = 'https://image.tmdb.org/t/p/w500'; // CDN TMDb para imagens

$controller = new FilmeController($pdo);

$busca = $_GET['busca'] ?? '';
$genero = $_GET['genero'] ?? '';
$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
if ($pagina < 1) $pagina = 1;
$limit = 12;
$offset = ($pagina - 1) * $limit;

$filmes = $controller->listar($limit, $offset, $busca, $genero);
$totalFilmes = $controller->contar($busca, $genero);
$totalPaginas = ceil($totalFilmes / $limit);
?>

<div class="container mt-5 text-light">
    <h2 class="mb-4 text-danger text-center">Catálogo de Filmes</h2>

    <!-- Formulário de busca e filtro -->
    <form method="GET" class="d-flex justify-content-center mb-4 gap-3 flex-wrap">
        <input type="text" name="busca" class="form-control w-auto" placeholder="Buscar por nome..." value="<?= htmlspecialchars($busca) ?>">

        <select name="genero" class="form-select w-auto">
            <option value="">Todos os Gêneros</option>
            <option value="Ação" <?= $genero === 'Ação' ? 'selected' : '' ?>>Ação</option>
            <option value="Comédia" <?= $genero === 'Comédia' ? 'selected' : '' ?>>Comédia</option>
            <option value="Terror" <?= $genero === 'Terror' ? 'selected' : '' ?>>Terror</option>
            <option value="Drama" <?= $genero === 'Drama' ? 'selected' : '' ?>>Drama</option>
            <option value="Fantasia" <?= $genero === 'Fantasia' ? 'selected' : '' ?>>Fantasia</option>
            <option value="Sci-Fi" <?= $genero === 'Sci-Fi' ? 'selected' : '' ?>>Sci-Fi</option>
            <!-- Adicione mais gêneros conforme necessário -->
        </select>

        <button class="btn btn-danger">Filtrar</button>
    </form>

    <?php if (!$filmes): ?>
        <p class="text-center">Nenhum filme encontrado.</p>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
            <?php foreach ($filmes as $filme):
                // Montar URL da imagem (local, URL ou default)
                if (!empty($filme['imagem'])) {
                    if (filter_var($filme['imagem'], FILTER_VALIDATE_URL)) {
                        $imagem = $filme['imagem'];
                    } elseif (file_exists(__DIR__ . "/../assets/img/" . $filme['imagem'])) {
                        $imagem = "/pangareflix/assets/img/" . $filme['imagem'];
                    } else {
                        $imagem = $baseUrl . $filme['imagem']; // tenta da TMDb
                    }
                } elseif (!empty($filme['poster_path'])) {
                    $imagem = $baseUrl . $filme['poster_path']; // TMDb poster_path se existir
                } else {
                    $imagem = "/pangareflix/assets/img/default.jpg"; // fallback padrão
                }
            ?>
                <div class="col">
                    <div class="card h-100 bg-dark text-light shadow border-danger">
                        <img src="<?= htmlspecialchars($imagem) ?>" class="card-img-top rounded" alt="<?= htmlspecialchars($filme['nome']) ?>">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= htmlspecialchars($filme['nome']) ?> (<?= $filme['ano_lancamento'] ?>)</h5>
                            <p class="card-text small text-muted mb-3">Gênero: <?= htmlspecialchars($filme['genero']) ?></p>
                            <a href="filme.php?id=<?= $filme['id_filme'] ?>" class="btn btn-danger mt-auto">Ver Detalhes</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Paginação simples -->
        <nav aria-label="Navegação de página" class="mt-4">
            <ul class="pagination justify-content-center">
                <li class="page-item <?= $pagina <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link" href="?pagina=<?= $pagina - 1 ?>&busca=<?= urlencode($busca) ?>&genero=<?= urlencode($genero) ?>" tabindex="-1">Anterior</a>
                </li>

                <?php for ($p = 1; $p <= $totalPaginas; $p++): ?>
                    <li class="page-item <?= $p == $pagina ? 'active' : '' ?>">
                        <a class="page-link" href="?pagina=<?= $p ?>&busca=<?= urlencode($busca) ?>&genero=<?= urlencode($genero) ?>"><?= $p ?></a>
                    </li>
                <?php endfor; ?>

                <li class="page-item <?= $pagina >= $totalPaginas ? 'disabled' : '' ?>">
                    <a class="page-link" href="?pagina=<?= $pagina + 1 ?>&busca=<?= urlencode($busca) ?>&genero=<?= urlencode($genero) ?>">Próximo</a>
                </li>
            </ul>
        </nav>
    <?php endif; ?>
</div>

<?php include('../includes/footer.php'); ?>
