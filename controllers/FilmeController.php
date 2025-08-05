<?php
require_once(__DIR__ . '/../config/db.php');

class FilmeController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Listar filmes com filtros e paginação
    public function listar($limit = 12, $offset = 0, $busca = '', $genero = '') {
        $query = "SELECT * FROM filmes WHERE 1";
        $params = [];

        if ($genero) {
            $query .= " AND genero LIKE ?";
            $params[] = "%$genero%";
        }
        if ($busca) {
            $query .= " AND nome LIKE ?";
            $params[] = "%$busca%";
        }

        $query .= " ORDER BY nome LIMIT $limit OFFSET $offset";

        $stmt = $this->pdo->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Contar filmes para paginação
    public function contar($busca = '', $genero = '') {
        $query = "SELECT COUNT(*) FROM filmes WHERE 1";
        $params = [];

        if ($genero) {
            $query .= " AND genero LIKE ?";
            $params[] = "%$genero%";
        }
        if ($busca) {
            $query .= " AND nome LIKE ?";
            $params[] = "%$busca%";
        }

        $stmt = $this->pdo->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    }

    // Buscar um filme pelo ID
    public function buscarPorId($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM filmes WHERE id_filme = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Adicionar novo filme
    public function adicionar($dados) {
        $stmt = $this->pdo->prepare("INSERT INTO filmes (nome, ano_lancamento, duracao, genero, faixa_etaria, descricao, imagem, poster_path)
                                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([
            $dados['nome'],
            $dados['ano_lancamento'],
            $dados['duracao'],
            $dados['genero'],
            $dados['faixa_etaria'],
            $dados['descricao'],
            $dados['imagem'],
            $dados['poster_path']
        ]);
    }

    // Editar filme
    public function editar($id, $dados) {
        $stmt = $this->pdo->prepare("UPDATE filmes SET nome = ?, ano_lancamento = ?, duracao = ?, genero = ?, faixa_etaria = ?, descricao = ?, imagem = ?, poster_path = ? WHERE id_filme = ?");
        return $stmt->execute([
            $dados['nome'],
            $dados['ano_lancamento'],
            $dados['duracao'],
            $dados['genero'],
            $dados['faixa_etaria'],
            $dados['descricao'],
            $dados['imagem'],
            $dados['poster_path'],
            $id
        ]);
    }

    // Excluir filme
    public function excluir($id) {
        $stmt = $this->pdo->prepare("DELETE FROM filmes WHERE id_filme = ?");
        return $stmt->execute([$id]);
    }
}
?>
