<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] !== 'admin') {
    header('Location: ../../index.php');
    exit;
}

require_once('../../config/db.php');

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: filmes.php');
    exit;
}

// Busca o filme para deletar a imagem associada
$stmt = $pdo->prepare("SELECT imagem FROM filmes WHERE id_filme = ?");
$stmt->execute([$id]);
$filme = $stmt->fetch(PDO::FETCH_ASSOC);

if ($filme) {
    // Apaga imagem do servidor, se existir
    if ($filme['imagem'] && file_exists('../../assets/img/' . $filme['imagem'])) {
        unlink('../../assets/img/' . $filme['imagem']);
    }

    // Deleta o filme
    $stmt = $pdo->prepare("DELETE FROM filmes WHERE id_filme = ?");
    $stmt->execute([$id]);
}

header('Location: filmes.php');
exit;
