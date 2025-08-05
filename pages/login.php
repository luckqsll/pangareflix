<?php
session_start();
require_once('../config/db.php');

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];

    if (!empty($email) && !empty($senha)) {
        // Busca o usuário no banco
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($senha, $usuario['senha'])) {
            // Login bem-sucedido, cria a sessão
            $_SESSION['usuario'] = [
                'id_usuario' => $usuario['id_usuario'],
                'nome' => $usuario['nome'],
                'email' => $usuario['email'],
                'tipo' => $usuario['tipo'],
                'avatar' => $usuario['avatar'] ?? '', // importante aqui!
                'vip' => $usuario['vip'] ?? 0          // opcional, mas bom incluir se usar
            ];

            // Cria cookie de último login (expira em 7 dias)
            setcookie('last_login', date('Y-m-d H:i:s'), time() + (60 * 60 * 24 * 7), "/");

            // Redireciona com base no tipo
            if ($usuario['tipo'] === 'admin') {
                header('Location: admin/painel.php');
            } else {
                header('Location: ../index.php');
            }
            exit;
        } else {
            $erro = "Email ou senha inválidos.";
        }
    } else {
        $erro = "Preencha todos os campos.";
    }
}
?>

<?php include('../includes/header.php'); ?>
<?php include('../includes/navbar.php'); ?>

<div class="container mt-5">
    <h2 class="text-danger text-center">Entrar no PangaréFlix</h2>

    <?php if (!empty($erro)): ?>
        <div class="alert alert-danger"><?= $erro ?></div>
    <?php endif; ?>

    <form method="POST" class="bg-dark p-4 rounded shadow w-50 mx-auto border border-danger">
        <div class="mb-3">
            <label class="form-label">E-mail:</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Senha:</label>
            <input type="password" name="senha" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-danger w-100">Entrar</button>
    </form>
</div>

<?php include('../includes/footer.php'); ?>
