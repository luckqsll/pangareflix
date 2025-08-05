<?php
session_start();
require_once(__DIR__ . '/../../config/db.php');

// Verifica se o usuário é admin
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: ../index.php');
    exit;
}

$id_comentario = (int)$_GET['id'];

// Deleta o comentário
$stmt = $pdo->prepare("DELETE FROM comentarios WHERE id_comentario = ?");
$stmt->execute([$id_comentario]);

// Redireciona para a página anterior (pode ajustar a URL)
header('Location: ' . $_SERVER['HTTP_REFERER']);
exit;
?>
