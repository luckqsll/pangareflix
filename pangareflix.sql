-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 03-Jul-2025 às 07:47
-- Versão do servidor: 10.4.32-MariaDB
-- versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `pangareflix`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `comentarios`
--

CREATE TABLE `comentarios` (
  `id_comentario` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `id_filme` int(11) NOT NULL,
  `usuario` varchar(100) NOT NULL,
  `comentario` text NOT NULL,
  `data_comentario` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `comentarios`
--

INSERT INTO `comentarios` (`id_comentario`, `id_usuario`, `id_filme`, `usuario`, `comentario`, `data_comentario`) VALUES
(6, 2, 7, 'Admin', 'dadasdasd', '2025-07-03 05:35:52'),
(7, 2, 7, 'Admin', 'asdasd', '2025-07-03 05:35:55');

-- --------------------------------------------------------

--
-- Estrutura da tabela `favoritos`
--

CREATE TABLE `favoritos` (
  `id_favorito` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `id_filme` int(11) NOT NULL,
  `data_adicionado` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `filmes`
--

CREATE TABLE `filmes` (
  `id_filme` int(11) NOT NULL,
  `nome` varchar(45) NOT NULL,
  `ano_lancamento` int(4) NOT NULL,
  `duracao` int(6) NOT NULL,
  `genero` varchar(30) NOT NULL,
  `faixa_etaria` int(4) NOT NULL,
  `descricao` text DEFAULT NULL,
  `imagem` varchar(255) DEFAULT NULL,
  `poster_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `filmes`
--

INSERT INTO `filmes` (`id_filme`, `nome`, `ano_lancamento`, `duracao`, `genero`, `faixa_etaria`, `descricao`, `imagem`, `poster_path`) VALUES
(1, 'Thunderbolts*', 2025, 0, 'Ação, Ficção Científica, Avent', 0, 'Depois de se verem presos em uma armadilha mortal, uma equipe não convencional de anti-heróis deve embarcar em uma missão perigosa que os forçará a confrontar os cantos mais sombrios de seus passados.', NULL, '/6xNX6f1HIq2cQA63vLDEiOqpeTS.jpg'),
(2, 'Premonição 6: Laços de Sangue', 2025, 0, 'Terror, Mistério', 0, 'Atormentada por um pesadelo violento recorrente, a estudante universitária Stefanie volta para casa para encontrar a única pessoa que pode quebrar o ciclo e salvar sua família do destino horrível que inevitavelmente os aguarda.', NULL, '/niTRdfNCT29PXU9YpPPuISrBIw7.jpg'),
(4, 'Lilo & Stitch', 2025, 0, 'Família, Ficção Científica, Co', 0, 'Stitch, um alienígena, chega ao planeta Terra após fugir de sua prisão e tenta se passar por um cachorro para se camuflar. As coisas mudam quando Lilo, uma travessa menina, o adota de um abrigo de animais. Juntos, eles aprendem os valores da amizade e família.', NULL, '/bLQN6DUNYN4NVzSY3Q53JwBRlgV.jpg'),
(5, 'Dose Dupla', 2024, 0, 'Crime, Suspense, Ação', 0, 'Acompanha um agente da polícia de Nova Iorque e a sua parceira novata, Angela, num dia difícil em que vivem o trabalho perigoso e rotineiro de ser agente na cidade.', NULL, '/gvWk6HFzZxULDuG8BI16RvbJ3g8.jpg'),
(7, 'Guerreiras do K-Pop', 2025, 0, 'Animação, Fantasia, Ação, Comé', 0, 'Quando não estão lotando estádios, as estrelas do K-pop Rumi, Mira e Zoey usam seus poderes secretos para proteger os fãs contra ameaças sobrenaturais.', NULL, '/iJSqkmLwgqj9MwARySBXMkYO7mG.jpg'),
(8, 'F1 - O Filme', 2025, 0, 'Ação, Drama', 0, 'Sonny Hayes, a lenda do automobilismo, é persuadido a deixar a aposentadoria para liderar uma equipe de Fórmula 1 em dificuldades—e ser mentor de um jovem piloto famoso—enquanto busca mais uma oportunidade de glória.', NULL, '/gxYDG8IpN9x6Cxtz09W3QpH0is6.jpg'),
(10, 'Distant', 2024, 0, 'Ficção Científica, Comédia, Aç', 0, 'A história acompanha um minerador de asteroides que, após um pouso forçado em um planeta alienígena, precisa atravessar um terreno acidentado, ficando sem oxigênio e sendo caçado por criaturas estranhas até encontrar o único sobrevivente.', NULL, '/czh8HOhsbBUKoKsmRmLQMCLHUev.jpg'),
(11, 'Round 6: Temporada 2 - Making Of', 2025, 0, 'Documentário', 0, 'Dos detalhes dos cenários aos arcos dos personagens: confira entrevistas com o elenco e o diretor sobre os bastidores da segunda temporada da série mais vista do mundo.', NULL, '/yQGaui0bQ5Ai3KIFBB45nTeIqad.jpg'),
(12, 'Kuang Bao Ju Xi', 2024, 0, 'Ação, Suspense, Terror', 0, '', NULL, '/9TFaFsSXedaALXTzba349euDeoY.jpg'),
(13, 'Extermínio: A Evolução', 2025, 0, 'Terror, Suspense, Ficção Cient', 0, 'Já se passaram quase três décadas desde que o vírus da raiva escapou de um laboratório de armas biológicas. Agora, sob uma quarentena rigidamente imposta, alguns conseguiram encontrar maneiras de sobreviver em meio aos infectados. Um desses grupos vive em uma pequena ilha, ligada ao continente por uma única passagem fortemente protegida. Quando um dos membros parte em uma missão rumo ao sombrio coração do continente, ele descobre segredos, maravilhas e horrores que transformaram não apenas os infectados, mas também outros sobreviventes.', NULL, '/rN1G5YsRS5pzCx3hdkEBN8NKn2R.jpg'),
(14, 'Jurassic World: Recomeço', 2025, 0, 'Ficção Científica, Aventura, A', 0, 'Este novo capítulo cheio de ação acompanha uma equipe intrépida que corre contra o tempo para obter amostras de DNA das três criaturas mais colossais da terra, do mar e do ar. Cinco anos após os eventos de Jurassic World: Domínio, a ecologia do planeta se mostrou amplamente inóspita para os dinossauros. Os remanescentes existem em ambientes equatoriais isolados, com climas semelhantes àqueles nos quais prosperaram no passado. As três criaturas mais colossais dessa biosfera tropical possuem a chave para um medicamento com benefícios milagrosos que podem salvar vidas humanas.', NULL, '/g81Wxr9rskMsmKx3RoPZP6PnlkX.jpg'),
(15, 'O Ritual', 2025, 0, 'Terror', 0, 'Dois padres — um questionando sua fé e outro dono de um passado conturbado — devem colocar de lado suas diferenças para tentar salvar uma jovem usando o exorcismo.', NULL, '/fQv7neaPTFjBzvKkysAA6FXDIz7.jpg'),
(17, 'Um Filme Minecraft', 2025, 0, 'Família, Comédia, Aventura, Fa', 0, 'Quatro desajustados enfrentam problemas comuns do dia a dia quando, de repente, são sugados por um portal misterioso para o Overworld: uma terra fascinante e cúbica, movida pela imaginação. Para voltarem para casa, eles precisarão dominar esse novo mundo enquanto embarcam em uma jornada mágica ao lado de um crafter experiente e inesperado: Steve.', NULL, '/4VtkIaj76TpQNfhDHXQDdT9uBN5.jpg'),
(18, 'Operação Vingança', 2025, 0, 'Suspense, Ação', 0, 'Depois que sua esposa é tragicamente morta em um ataque terrorista em Londres, um criptógrafo da CIA exige que seus chefes vão atrás dos assassinos. Quando fica claro que eles não agirão devido a prioridades internas conflitantes, ele chantageia a agência para treiná-lo e deixá-lo ir atrás deles sozinho.', NULL, '/bAQAGxxqwK8bcqEYLEo6cN7UNn6.jpg'),
(23, 'trem o filme', 2025, 222, 'homem', 2, 'homem trem assustador', '6865f5879473a.jpg', NULL),
(24, 'The Twisters', 2024, 0, 'Ação, Aventura, Drama', 0, '', NULL, '/8OP3h80BzIDgmMNANVaYlQ6H4Oc.jpg'),
(25, '鬼吹灯：献王虫谷', 2023, 0, 'Ação, Aventura, Terror', 0, '', NULL, '/7Hk1qxAvZi9H9cfBb4iHkoGjapH.jpg'),
(26, '오징어 게임: 벽난로', 2024, 0, '', 0, '', NULL, '/cIIMvxLztRs1MbXH0oqaw3SGV0q.jpg');

-- --------------------------------------------------------

--
-- Estrutura da tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `tipo` enum('usuario','admin') DEFAULT 'usuario',
  `vip` tinyint(1) DEFAULT 0,
  `avatar` varchar(255) DEFAULT NULL,
  `data_cadastro` timestamp NOT NULL DEFAULT current_timestamp(),
  `imagem` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nome`, `email`, `senha`, `tipo`, `vip`, `avatar`, `data_cadastro`, `imagem`) VALUES
(2, 'Admin', 'admin@teste.com', '$2y$10$NtWaXqPNiIpTf8u8vNZiie38Ef6svjky.e150OMm06e9usAr8kZy.', 'admin', 0, 'user_2_1751521622.jpg', '2025-07-03 01:34:12', NULL),
(3, 'vito', 'teste2@gmail.com', '$2y$10$aEhBKxgwRQ1O4UvsQAtsu.y89A4hA.hCjkZlBvbah7L2D6aqRkBTW', 'admin', 0, 'user_3_1751519571.jpg', '2025-07-03 01:41:06', 'user_3_1751518992.jpg'),
(4, 'oieteste', 'testando@gmail.com', '$2y$10$YjRqoqH5KHjK7PGFsWnyO.o8ftqjRrz2bwDk5cMHOUD893Q57FYMy', 'usuario', 0, NULL, '2025-07-03 05:37:41', NULL);

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `comentarios`
--
ALTER TABLE `comentarios`
  ADD PRIMARY KEY (`id_comentario`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `id_filme` (`id_filme`);

--
-- Índices para tabela `favoritos`
--
ALTER TABLE `favoritos`
  ADD PRIMARY KEY (`id_favorito`),
  ADD UNIQUE KEY `unique_favorito` (`id_usuario`,`id_filme`),
  ADD KEY `id_filme` (`id_filme`);

--
-- Índices para tabela `filmes`
--
ALTER TABLE `filmes`
  ADD PRIMARY KEY (`id_filme`);

--
-- Índices para tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `comentarios`
--
ALTER TABLE `comentarios`
  MODIFY `id_comentario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de tabela `favoritos`
--
ALTER TABLE `favoritos`
  MODIFY `id_favorito` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `filmes`
--
ALTER TABLE `filmes`
  MODIFY `id_filme` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `comentarios`
--
ALTER TABLE `comentarios`
  ADD CONSTRAINT `comentarios_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`),
  ADD CONSTRAINT `comentarios_ibfk_2` FOREIGN KEY (`id_filme`) REFERENCES `filmes` (`id_filme`);

--
-- Limitadores para a tabela `favoritos`
--
ALTER TABLE `favoritos`
  ADD CONSTRAINT `favoritos_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`),
  ADD CONSTRAINT `favoritos_ibfk_2` FOREIGN KEY (`id_filme`) REFERENCES `filmes` (`id_filme`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
