<?php
require_once(__DIR__ . '/../config/db.php');

class ComentarioController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function listarPorFilme($id_filme) {
        $stmt = $this->pdo->prepare("SELECT * FROM comentarios WHERE id_filme = ? ORDER BY data_comentario DESC");
        $stmt->execute([$id_filme]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function adicionar($id_filme, $id_usuario, $comentario) {
        $nome_usuario = $_SESSION['usuario']['nome'] ?? 'Anônimo';  // Pegando o nome do usuário da sessão
        $sql = "INSERT INTO comentarios (id_filme, id_usuario, usuario, comentario, data_comentario) 
                VALUES (?, ?, ?, ?, NOW())";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id_filme, $id_usuario, $nome_usuario, $comentario]);
    }
}
?>
