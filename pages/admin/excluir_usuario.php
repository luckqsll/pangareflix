<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] !== 'admin') {
    header('Location: ../../index.php');
    exit;
}

require_once('../../config/db.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Não permite excluir o próprio usuário logado
    if ($_SESSION['usuario']['id_usuario'] == $id) {
        echo "Você não pode excluir a si mesmo.";
        exit;
    }

    $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id_usuario = ?");
    $stmt->execute([$id]);
}

header('Location: painel.php');
exit;
?>
