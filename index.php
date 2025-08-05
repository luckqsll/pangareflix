<?php
// Se quiser que a home fique em pages/home.php,
// podemos redirecionar automaticamente para lá.

$paginaHome = 'pages/home.php';

// Verifica se o arquivo home.php existe, se sim, redireciona:
if (file_exists($paginaHome)) {
    header('Location: ' . $paginaHome);
    exit;
}

// Caso contrário, exibe uma mensagem simples ou conteúdo fallback:
include('includes/header.php');
include('includes/navbar.php');
?>

<div class="container mt-5 text-center">
    <h1>Bem-vindo ao <span class="text-danger">PangaréFlix</span></h1>
    <p>Seu destino para alugar os filmes mais "pangarentos" do mundo!</p>
</div>

<?php include('includes/footer.php'); ?>
