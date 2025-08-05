<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Definir caminho do avatar default
$avatar = "/pangareflix/assets/img/default-user.png";

// Se usuário logado, verificar se tem avatar customizado
if (isset($_SESSION['usuario'])) {
    $avatarPath = __DIR__ . "/../assets/avatars/" . ($_SESSION['usuario']['avatar'] ?? '');
    if (!empty($_SESSION['usuario']['avatar']) && file_exists($avatarPath)) {
        $avatar = "/pangareflix/assets/avatars/" . htmlspecialchars($_SESSION['usuario']['avatar']);
    }
}
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-black border-bottom border-danger">
  <div class="container">
    <a class="navbar-brand fw-bold text-danger d-flex align-items-center" href="/pangareflix/index.php">
        <img src="/pangareflix/assets/img/logo.png" alt="Logo" width="40" height="40" class="me-2">
        <span>PangareFlix</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Alternar navegação">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">

        <!-- Link para catálogo -->
        <li class="nav-item">
          <a class="nav-link" href="/pangareflix/pages/filmes.php">Catálogo</a>
        </li>

        <?php if (isset($_SESSION['usuario'])): ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <img src="<?= $avatar ?>" alt="Avatar de <?= htmlspecialchars($_SESSION['usuario']['nome']) ?>" class="rounded-circle me-2" width="32" height="32">
              <?= htmlspecialchars($_SESSION['usuario']['nome']) ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="/pangareflix/pages/perfil.php">Perfil</a></li>
              <?php if ($_SESSION['usuario']['tipo'] === 'admin'): ?>
                <li><a class="dropdown-item" href="/pangareflix/pages/admin/painel.php">Admin</a></li>
                <li><a class="dropdown-item" href="/pangareflix/pages/admin/usuarios.php">Gerenciar Usuários</a></li>
              <?php endif; ?>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-danger" href="/pangareflix/logout.php">Sair</a></li>
            </ul>
          </li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="/pangareflix/pages/login.php">Entrar</a></li>
          <li class="nav-item"><a class="nav-link" href="/pangareflix/pages/cadastro.php">Cadastrar</a></li>
        <?php endif; ?>

      </ul>
    </div>
  </div>
</nav>
