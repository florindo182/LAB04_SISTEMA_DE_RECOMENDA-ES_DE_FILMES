<?php

class Filme
{
  private $db;
  private $apiKey = "76b58c4d616fb30fe714eb941603bccc"; // Substitui pela tua chave do TMDB
  private $baseUrl = "https://api.themoviedb.org/3";

  public function __construct($db)
  {
    $this->db = $db;
  }

  // Busca filmes na API externa (TMDB)
  public function searchExternal($titulo)
  {
    $url = "{$this->baseUrl}/search/movie?api_key={$this->apiKey}&query=" . urlencode($titulo) . "&language=pt-PT";

    $response = file_get_contents($url);
    return json_decode($response, true);
  }

  private function mapearGeneros($ids)
  {
    if (empty($ids) || !is_array($ids))
      return "N/A";

    $generos_map = [
      28 => "Ação",
      12 => "Aventura",
      16 => "Animação",
      35 => "Comédia",
      80 => "Crime",
      99 => "Documentário",
      18 => "Drama",
      10751 => "Família",
      14 => "Fantasia",
      36 => "História",
      27 => "Terror",
      10402 => "Música",
      9648 => "Mistério",
      10749 => "Romance",
      878 => "Ficção Científica",
      10770 => "Cinema TV",
      53 => "Suspense",
      10752 => "Guerra",
      37 => "Faroeste"
    ];

    $nomes = [];
    foreach ($ids as $id) {
      if (isset($generos_map[$id])) {
        $nomes[] = $generos_map[$id];
      }
    }

    // Retorna os 3 primeiros géneros separados por vírgula
    return implode(", ", array_slice($nomes, 0, 3));
  }

  public function importarDoTMDB($dados)
  {
    $query = "INSERT INTO filmes (tmdb_id, titulo, genero, sinopse, ano_lancamento, capa_url) 
                  VALUES (:tmdb_id, :titulo, :genero, :sinopse, :ano, :capa)
                  ON DUPLICATE KEY UPDATE 
                  titulo = VALUES(titulo), 
                  genero = VALUES(genero),
                  sinopse = VALUES(sinopse), 
                  capa_url = VALUES(capa_url)";

    $stmt = $this->db->prepare($query);

    $ano = isset($dados['release_date']) ? substr($dados['release_date'], 0, 4) : null;
    $capa = isset($dados['poster_path']) ? "https://image.tmdb.org/t/p/w500" . $dados['poster_path'] : null;

    // Chamada ao mapeador profissional
    $generos_texto = $this->mapearGeneros($dados['genre_ids'] ?? []);

    $parametros = [
      ":tmdb_id" => $dados['id'],
      "genero" => $generos_texto,
      ":titulo" => $dados['title'],
      ":sinopse" => $dados['overview'] ?? '',
      ":ano" => $ano,
      ":capa" => $capa
    ];

    return $stmt->execute($parametros);
  }
  // Lista filmes da nossa base de dados (CRUD - Read)
  public function listarLocal()
  {
    $query = "SELECT * FROM filmes ORDER BY criado_em DESC";
    $stmt = $this->db->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll();
  }
}