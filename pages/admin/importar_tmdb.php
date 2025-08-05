<?php
// importar_tmdb.php
require_once('../../config/db.php'); // ajuste o caminho conforme necessário// edit2: caminho ajustado 

// API key TMDb (pega no site da TMDb)
$apiKey = '2e36d55c028c40acd1c8a0a79be68714';

// Base da URL para imagens TMDb
$baseUrl = 'https://image.tmdb.org/t/p/w500';

// Função para mapear os ids de gênero da TMDb para nomes legíveis em português
function mapearGeneros($ids) {
    $generosMap = [
        28 => 'Ação',
        12 => 'Aventura',
        16 => 'Animação',
        35 => 'Comédia',
        80 => 'Crime',
        99 => 'Documentário',
        18 => 'Drama',
        10751 => 'Família',
        14 => 'Fantasia',
        36 => 'História',
        27 => 'Terror',
        10402 => 'Música',
        9648 => 'Mistério',
        10749 => 'Romance',
        878 => 'Ficção Científica',
        10770 => 'Cinema TV',
        53 => 'Suspense',
        10752 => 'Guerra',
        37 => 'Faroeste',
    ];

    $nomes = [];
    foreach ($ids as $id) {
        if (isset($generosMap[$id])) {
            $nomes[] = $generosMap[$id];
        }
    }
    return implode(', ', $nomes);
}

// Buscar filmes populares da TMDb, página 1 (pode ajustar a paginação depois)
$url = "https://api.themoviedb.org/3/movie/popular?api_key=$apiKey&language=pt-BR&page=1";

$response = file_get_contents($url);
$data = json_decode($response, true);

if (!$data || !isset($data['results'])) {
    die("Erro ao buscar dados da TMDb");
}

foreach ($data['results'] as $movie) {
    $nome = $movie['title'];
    $ano_lancamento = substr($movie['release_date'], 0, 4) ?: null;
    $duracao = 0; // Duração específica requer outra API call, pode ser implementado depois
    $genero = mapearGeneros($movie['genre_ids']);
    $faixa_etaria = $movie['adult'] ? 18 : 0;
    $descricao = $movie['overview'];
    $poster_path = $movie['poster_path']; // salva só o caminho do poster da TMDb

    // Verificar se o filme já existe para evitar duplicatas
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM filmes WHERE nome = ? AND ano_lancamento = ?");
    $stmt->execute([$nome, $ano_lancamento]);
    $exists = $stmt->fetchColumn();

    if (!$exists) {
        $stmt = $pdo->prepare("INSERT INTO filmes (nome, ano_lancamento, duracao, genero, faixa_etaria, descricao, poster_path) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nome, $ano_lancamento, $duracao, $genero, $faixa_etaria, $descricao, $poster_path]);
        echo "Inserido: $nome\n";
    } else {
        echo "Já existe: $nome\n";
    }
}

echo "Importação finalizada.\n";
?>
