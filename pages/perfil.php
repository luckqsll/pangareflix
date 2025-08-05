<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

require_once('../config/db.php');
include('../includes/header.php');
include('../includes/navbar.php');

// Buscar os dados atualizados do usuário, incluindo avatar, data de cadastro, vip
$id = $_SESSION['usuario']['id_usuario'];

$stmt = $pdo->prepare("SELECT nome, email, tipo, avatar, data_cadastro, vip FROM usuarios WHERE id_usuario = ?");
$stmt->execute([$id]);
$usuario = $stmt->fetch();

if (!$usuario) {
    echo "<div class='container mt-5 text-light'>Usuário não encontrado.</div>";
    include('../includes/footer.php');
    exit;
}

// Caminho do avatar, fallback para padrão
$avatar = "/pangareflix/assets/img/default-user.png";
if (!empty($usuario['avatar']) && file_exists(__DIR__ . "/../assets/avatars/" . $usuario['avatar'])) {
    $avatar = "/pangareflix/assets/avatars/" . $usuario['avatar'];
}
?>

<div class="container mt-5 text-light">
    <h2 class="mb-4">Meu Perfil</h2>

    <div class="card bg-dark text-light shadow w-75 mx-auto">
        <div class="card-body d-flex flex-column flex-md-row align-items-center gap-4">

            <div class="text-center">
                <img src="<?= htmlspecialchars($avatar) ?>" alt="Avatar de <?= htmlspecialchars($usuario['nome']) ?>" class="rounded-circle shadow" width="150" height="150">
            </div>

            <div class="flex-grow-1">
                <h3>Olá, <?= htmlspecialchars($usuario['nome']) ?>!</h3>
                <p><strong>Email:</strong> <?= htmlspecialchars($usuario['email']) ?></p>
                <p><strong>Tipo de Conta:</strong> <?= $usuario['tipo'] === 'admin' ? 'Administrador' : 'Usuário Comum' ?></p>
                <p><strong>Status VIP:</strong> 
                    <?= $usuario['vip'] ? '<span class="badge bg-success">VIP</span>' : '<span class="badge bg-secondary">Comum</span>' ?>
                </p>
                <p><strong>Data de Cadastro:</strong> <?= date('d/m/Y', strtotime($usuario['data_cadastro'])) ?></p>

                <a href="editar_perfil.php" class="btn btn-warning mt-3">Editar Perfil</a>
            </div>

        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>
