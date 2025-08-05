<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] !== 'admin') {
    header('Location: ../../index.php');
    exit;
}

require_once('../../config/db.php');

if (!isset($_GET['id'])) {
    header('Location: painel.php');
    exit;
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id_usuario = ?");
$stmt->execute([$id]);
$usuario = $stmt->fetch();

if (!$usuario) {
    echo "Usuário não encontrado.";
    exit;
}

// Atualizar usuário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $tipo = $_POST['tipo'];

    $stmt = $pdo->prepare("UPDATE usuarios SET nome = ?, email = ?, tipo = ? WHERE id_usuario = ?");
    if ($stmt->execute([$nome, $email, $tipo, $id])) {
        header('Location: painel.php');
        exit;
    } else {
        echo "Erro ao atualizar usuário.";
    }
}
?>

<?php include('../../includes/header.php'); ?>
<?php include('../../includes/navbar.php'); ?>

<div class="container mt-5">
    <h3 class="text-light">Editar Usuário</h3>
    <form method="POST" class="bg-dark p-4 rounded w-50 border border-warning">
        <div class="mb-3">
            <label class="form-label text-light">Nome</label>
            <input type="text" name="nome" value="<?= htmlspecialchars($usuario['nome']) ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label text-light">E-mail</label>
            <input type="email" name="email" value="<?= htmlspecialchars($usuario['email']) ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label text-light">Tipo</label>
            <select name="tipo" class="form-select" required>
                <option value="usuario" <?= $usuario['tipo'] == 'usuario' ? 'selected' : '' ?>>Usuário</option>
                <option value="admin" <?= $usuario['tipo'] == 'admin' ? 'selected' : '' ?>>Administrador</option>
            </select>
        </div>
        <button type="submit" class="btn btn-warning w-100">Salvar Alterações</button>
        <a href="painel.php" class="btn btn-secondary w-100 mt-2">Cancelar</a>
    </form>
</div>

<?php include('../../includes/footer.php'); ?>
