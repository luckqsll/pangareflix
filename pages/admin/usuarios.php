<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] !== 'admin') {
    header('Location: /pangareflix/pages/login.php');
    exit;
}

require_once('../../config/db.php');

// Atualizar status VIP se pedido
if (isset($_GET['vip']) && isset($_GET['id'])) {
    $vip = $_GET['vip'] == 1 ? 1 : 0;
    $id_usuario = (int) $_GET['id'];
    $stmt = $pdo->prepare("UPDATE usuarios SET vip = ? WHERE id_usuario = ?");
    $stmt->execute([$vip, $id_usuario]);
    header('Location: usuarios.php');
    exit;
}

// Buscar todos usuários
$stmt = $pdo->query("SELECT id_usuario, nome, email, tipo, vip FROM usuarios ORDER BY nome");
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include('../../includes/header.php'); ?>
<?php include('../../includes/navbar.php'); ?>

<div class="container mt-5 text-light">
    <h2 class="mb-4 text-danger">Gerenciar Usuários</h2>

    <div class="table-responsive shadow rounded">
        <table class="table table-dark table-hover align-middle">
            <thead class="table-danger">
                <tr>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Tipo</th>
                    <th>Status VIP</th>
                    <th class="text-center">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $u): ?>
                <tr>
                    <td><?= htmlspecialchars($u['nome']) ?></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td><?= $u['tipo'] === 'admin' ? '<span class="badge bg-danger">Administrador</span>' : '<span class="badge bg-secondary">Usuário</span>' ?></td>
                    <td><?= $u['vip'] ? '<span class="badge bg-success">VIP</span>' : '<span class="badge bg-secondary">Regular</span>' ?></td>
                    <td class="text-center">
                        <!-- Botão VIP -->
                        <?php if ($u['vip']): ?>
                            <a href="usuarios.php?id=<?= $u['id_usuario'] ?>&vip=0" class="btn btn-sm btn-warning" title="Remover VIP">
                                <i class="bi bi-star-fill"></i> Remover VIP
                            </a>
                        <?php else: ?>
                            <a href="usuarios.php?id=<?= $u['id_usuario'] ?>&vip=1" class="btn btn-sm btn-success" title="Dar VIP">
                                <i class="bi bi-star"></i> Dar VIP
                            </a>
                        <?php endif; ?>

                        <!-- Botão Editar -->
                        <a href="editar_usuario.php?id=<?= $u['id_usuario'] ?>" class="btn btn-sm btn-primary ms-2" title="Editar Usuário">
                            <i class="bi bi-pencil"></i> Editar
                        </a>

                        <!-- Botão Excluir, exceto para o próprio usuário logado -->
                        <?php if ($u['id_usuario'] != $_SESSION['usuario']['id_usuario']): ?>
                            <a href="../admin/excluir_usuario.php?id=<?= $u['id_usuario'] ?>"
                            class="btn btn-sm btn-danger ms-2"
                            onclick="return confirm('Tem certeza que deseja excluir o usuário <?= htmlspecialchars($u['nome']) ?>? Esta ação não pode ser desfeita.')"
                            title="Excluir Usuário">
                                <i class="bi bi-trash"></i> Excluir
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <a href="painel.php" class="btn btn-danger mt-4">Voltar ao Painel</a>
</div>

<?php include('../../includes/footer.php'); ?>
