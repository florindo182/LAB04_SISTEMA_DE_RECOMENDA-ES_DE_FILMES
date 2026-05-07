<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: text/csv; charset=utf-8");
header("Content-Disposition: attachment; filename=meus_favoritos.csv");

require_once "../config/database.php";

$database = new Database();
$db = $database->connect();

// Pegamos o ID do utilizador via GET
$utilizador_id = $_GET['utilizador_id'] ?? null;

if (!$utilizador_id) {
  die("ID do utilizador é obrigatório para exportar.");
}

// Criar o "ponteiro" para a saída do ficheiro (output stream)
$output = fopen("php://output", "w");

// 1. Escrever o cabeçalho do CSV (UTF-8 BOM para o Excel ler acentos corretamente)
fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));
fputcsv($output, ['Título', 'Género', 'Ano', 'Minha Nota', 'Meu Comentário', 'Data']);

// 2. Query profissional com JOIN para cruzar Filmes e Avaliações
$query = "SELECT f.titulo, f.genero, f.ano_lancamento, a.nota, a.comentario, a.data_avaliacao 
          FROM avaliacoes a
          JOIN filmes f ON a.filme_id = f.id  -- Mudamos de f.tmdb_id para f.id
          WHERE a.utilizador_id = :u_id
          ORDER BY a.nota DESC";

$stmt = $db->prepare($query);
$stmt->bindParam(":u_id", $utilizador_id, PDO::PARAM_INT);
$stmt->execute();

// 3. Percorrer os resultados e escrever no CSV
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
  fputcsv($output, $row);
}

fclose($output);
exit;