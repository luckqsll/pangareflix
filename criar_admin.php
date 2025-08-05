<?php
require_once('config/db.php');

$nome = 'Admin Teste';
$email = 'admin@teste.com';
$senha = password_hash('senha123', PASSWORD_DEFAULT);
$tipo = 'admin';

$stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha, tipo) VALUES (?, ?, ?, ?)");
if ($stmt->execute([$nome, $email, $senha, $tipo])) {
    echo "Admin criado com sucesso.";
} else {
    echo "Erro ao criar admin.";
}
?>
