<?php
session_start();
require_once('../config/db.php');

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];
    $tipo = 'usuario'; // sempre cadastra como usuário comum

    if (!empty($nome) && !empty($email) && !empty($senha)) {
        // Verifica se email já existe
        $verifica = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
        $verifica->execute([$email]);
        if ($verifica->rowCount() > 0) {
            $erro = "Email já cadastrado.";
        } else {
            // Criptografa a senha
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

            // Insere no banco
            $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha, tipo) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$nome, $email, $senhaHash, $tipo])) {
                $_SESSION['usuario'] = [
                    'nome' => $nome,
                    'email' => $email,
                    'tipo' => $tipo
                ];
                header('Location: ../index.php');
                exit;
            } else {
                $erro = "Erro ao cadastrar.";
            }
        }
    } else {
        $erro = "Preencha todos os campos.";
    }
}
?>

<?php include('../includes/header.php'); ?>
<?php include('../includes/navbar.php'); ?>

<div class="container mt-5">
    <h2 class="text-danger text-center">Cadastro no PangaréFlix</h2>

    <?php if (!empty($erro)): ?>
        <div class="alert alert-danger"><?= $erro ?></div>
    <?php endif; ?>

    <form method="POST" class="bg-dark p-4 rounded shadow w-50 mx-auto border border-danger">
        <div class="mb-3">
            <label class="form-label">Nome:</label>
            <input type="text" name="nome" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">E-mail:</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Senha:</label>
            <input type="password" name="senha" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-danger w-100">Cadastrar</button>
    </form>
</div>

<?php include('../includes/footer.php'); ?>
