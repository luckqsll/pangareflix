<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] !== 'admin') {
    header('Location: ../../index.php');
    exit;
}

require_once('../../config/db.php');
require_once('../../controllers/FilmeController.php');
$controller = new FilmeController($pdo);

// Buscar filmes para listagem
$stmt = $pdo->query("SELECT * FROM filmes ORDER BY nome");
$filmes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Buscar total de filmes
$totalFilmes = count($filmes);

// Buscar filmes recentes (últimos 5 adicionados)
$stmtRecentes = $pdo->query("SELECT nome FROM filmes ORDER BY id_filme DESC LIMIT 5");
$filmesRecentes = $stmtRecentes->fetchAll(PDO::FETCH_ASSOC);

include('../../includes/header.php');
include('../../includes/navbar.php');
?>

<div class="container-fluid p-4 text-light">
    <h1 class="mb-4">Painel Administrativo - PangaréFlix</h1>

    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card bg-danger text-white shadow-sm">
                <div class="card-body">
                    <h5>Total de Filmes</h5>
                    <h2><?= $totalFilmes ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-warning text-dark shadow-sm">
                <div class="card-body">
                    <h5>Filmes Recentes</h5>
                    <ul class="mb-0" style="list-style:none; padding-left: 0;">
                        <?php foreach ($filmesRecentes as $filmeRecente): ?>
                            <li><?= htmlspecialchars($filmeRecente['nome']) ?></li>
                        <?php endforeach; ?>
                        <?php if (!$filmesRecentes) echo '<li>Sem filmes recentes</li>'; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <input type="search" id="buscarFilme" placeholder="Buscar filme..." class="form-control w-50" aria-label="Buscar filme">

        <div>
            <a href="adicionar_filme.php" class="btn btn-danger btn-lg shadow-sm me-2">
                <i class="bi bi-plus-circle-fill"></i> Adicionar Filme
            </a>

            <a href="listar_filmes.php" class="btn btn-warning btn-lg shadow-sm">
                <i class="bi bi-pencil-square"></i> Editar Filmes
            </a>
        </div>
    </div>

    <?php if ($totalFilmes === 0): ?>
        <p>Nenhum filme cadastrado ainda.</p>
    <?php else: ?>
        <table class="table table-dark table-striped table-bordered align-middle" id="tabelaFilmes">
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
                            <a href="editar_filme.php?id=<?= $filme['id_filme'] ?>" class="btn btn-warning btn-sm" data-bs-toggle="tooltip" title="Editar">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <button class="btn btn-danger btn-sm btn-excluir" 
                                    data-id="<?= $filme['id_filme'] ?>" 
                                    data-nome="<?= htmlspecialchars($filme['nome'], ENT_QUOTES) ?>" 
                                    data-bs-toggle="tooltip" title="Excluir">
                                <i class="bi bi-trash-fill"></i>
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php if (isset($_GET['importados'])): ?>
    <div class="alert alert-success mt-4">
        <?= $_GET['importados'] ?> filme(s) importado(s) com sucesso da API TMDb!
    </div>
<?php endif; ?>

<div class="mt-4 mb-5">
    <a href="importar_tmdb.php" class="btn btn-primary btn-lg w-100">
        <i class="bi bi-cloud-download-fill"></i> Importar Filmes da API TMDb
    </a>
</div>

<!-- Modal de confirmação de exclusão -->
<div class="modal fade" id="confirmExcluirModal" tabindex="-1" aria-labelledby="confirmExcluirLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content bg-dark text-light">
      <div class="modal-header">
        <h5 class="modal-title" id="confirmExcluirLabel">Confirmar Exclusão</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body">
        Deseja realmente excluir o filme <strong id="nomeFilmeExcluir"></strong>?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <a href="#" id="btnConfirmarExcluir" class="btn btn-danger">Excluir</a>
      </div>
    </div>
  </div>
</div>

<?php include('../../includes/footer.php'); ?>

<script>
  // Ativa tooltips Bootstrap
  var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
  tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl)
  })

  // Filtrar tabela ao digitar na busca
  document.getElementById('buscarFilme').addEventListener('input', function() {
    const filtro = this.value.toLowerCase();
    const linhas = document.querySelectorAll('#tabelaFilmes tbody tr');
    linhas.forEach(linha => {
      linha.style.display = linha.textContent.toLowerCase().includes(filtro) ? '' : 'none';
    });
  });

  // Modal exclusão
  const modalExcluir = new bootstrap.Modal(document.getElementById('confirmExcluirModal'));
  const nomeFilmeExcluir = document.getElementById('nomeFilmeExcluir');
  const btnConfirmarExcluir = document.getElementById('btnConfirmarExcluir');

  document.querySelectorAll('.btn-excluir').forEach(btn => {
    btn.addEventListener('click', () => {
      const id = btn.getAttribute('data-id');
      const nome = btn.getAttribute('data-nome');
      nomeFilmeExcluir.textContent = nome;
      btnConfirmarExcluir.href = 'excluir_filme.php?id=' + id;
      modalExcluir.show();
    });
  });
</script>
