<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET");

require_once "../config/database.php";
require_once "../src/Avaliacao.php";

$database = new Database();
$db = $database->connect();
$avObj = new Avaliacao($db);

$method = $_SERVER['REQUEST_METHOD'];

if ($method == 'POST') {
  $data = json_decode(file_get_contents("php://input"));

  if (!empty($data->utilizador_id) && !empty($data->filme_id) && !empty($data->nota)) {
    if ($avObj->salvar($data->utilizador_id, $data->filme_id, $data->nota, $data->comentario ?? "")) {
      http_response_code(200);
      echo json_encode(["message" => "Avaliação guardada com sucesso!"]);
    } else {
      http_response_code(500);
      echo json_encode(["message" => "Erro ao guardar avaliação."]);
    }
  } else {
    http_response_code(400);
    echo json_encode(["message" => "Dados incompletos (ID utilizador, ID filme e nota são obrigatórios)."]);
  }
}

if ($method == 'GET') {
  // Captura o id da URL: ?filme_id=XXX
  $filme_id = $_GET['filme_id'] ?? null;

  if ($filme_id) {
    $lista = $avObj->listarPorFilme($filme_id);
    echo json_encode($lista);
  } else {
    http_response_code(400);
    echo json_encode(["message" => "ID do filme não fornecido."]);
  }
}