<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once "../config/database.php";
require_once "../src/Filme.php";

$database = new Database();
$db = $database->connect();
$filmeObj = new Filme($db);

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

if ($method == 'GET') {
  // Ação: Procurar filmes na API externa para adicionar ao sistema
  if ($action == 'search_external' && !empty($_GET['query'])) {
    $resultados = $filmeObj->searchExternal($_GET['query']);
    echo json_encode($resultados);
  }
  // Ação: Listar filmes que já estão no nosso banco
  else {
    $lista = $filmeObj->listarLocal();
    echo json_encode($lista);
  }
}

if ($method == 'POST') {
  // Recebe os dados do TMDB e guarda localmente
  $data = json_decode(file_get_contents("php://input"), true);

  if ($filmeObj->importarDoTMDB($data)) {
    http_response_code(201);
    echo json_encode(["message" => "Filme importado com sucesso!"]);
  } else {
    http_response_code(500);
    echo json_encode(["message" => "Erro ao importar filme."]);
  }
}