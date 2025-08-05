<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

require_once('../config/db.php');
include('../includes/header.php');
include('../includes/navbar.php');

$id = $_SESSION['usuario']['id_usuario'];

$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id_usuario = ?");
$stmt->execute([$id]);
$usuario = $stmt->fetch();

$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];
    $avatar = $usuario['avatar']; // usa avatar agora

    if (!$nome || !$email) {
        $erro = "Nome e e-mail são obrigatórios.";
    } else {
        // Upload de avatar
        if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));
            $extensoesPermitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

            if (in_array($ext, $extensoesPermitidas)) {
                $nomeAvatar = 'user_' . $id . '_' . time() . '.' . $ext;
                $uploadDir = __DIR__ . '/../assets/avatars/';  // pasta consistente com exibição
                $caminho = $uploadDir . $nomeAvatar;

                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                if (move_uploaded_file($_FILES['imagem']['tmp_name'], $caminho)) {
                    $avatar = $nomeAvatar;
                } else {
                    $erro = "Erro ao fazer upload da imagem.";
                }
            } else {
                $erro = "Formato de imagem inválido. Use JPG, PNG, GIF ou WEBP.";
            }
        }

        if (!$erro) {
            $sql = "UPDATE usuarios SET nome = ?, email = ?, avatar = ?";
            $params = [$nome, $email, $avatar];

            if (!empty($senha)) {
                $hash = password_hash($senha, PASSWORD_DEFAULT);
                $sql .= ", senha = ?";
                $params[] = $hash;
            }

            $sql .= " WHERE id_usuario = ?";
            $params[] = $id;

            $stmt = $pdo->prepare($sql);
            if ($stmt->execute($params)) {
                $sucesso = "Dados atualizados com sucesso!";
                $_SESSION['usuario']['nome'] = $nome;
                $_SESSION['usuario']['email'] = $email;
                $_SESSION['usuario']['avatar'] = $avatar;
            } else {
                $erro = "Erro ao atualizar.";
            }
        }
    }
}
?>

<div class="container mt-5 text-light">
    <h2>Editar Perfil</h2>

    <?php if ($erro): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
    <?php elseif ($sucesso): ?>
        <div class="alert alert-success"><?= htmlspecialchars($sucesso) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="bg-dark p-4 rounded w-50 border border-warning">
        <div class="mb-3">
            <label class="form-label text-light">Nome</label>
            <input type="text" name="nome" class="form-control" value="<?= htmlspecialchars($usuario['nome']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label text-light">E-mail</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($usuario['email']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label text-light">Nova Senha (opcional)</label>
            <input type="password" name="senha" class="form-control" autocomplete="new-password">
        </div>
        <div class="mb-3">
            <label class="form-label text-light">Imagem de Perfil (opcional)</label>
            <input type="file" name="imagem" class="form-control" accept=".jpg,.jpeg,.png,.gif,.webp">
            <?php if (!empty($usuario['avatar'])): ?>
                <img src="/pangareflix/assets/avatars/<?= htmlspecialchars($usuario['avatar']) ?>" alt="Avatar" class="mt-3 rounded" width="100">
            <?php endif; ?>
        </div>
        <button type="submit" class="btn btn-warning w-100">Salvar Alterações</button>
        <a href="perfil.php" class="btn btn-secondary w-100 mt-2">Cancelar</a>
    </form>
</div>

<?php include('../includes/footer.php'); ?>
