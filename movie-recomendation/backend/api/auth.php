<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

require_once "../config/database.php";
require_once "../src/Auth.php";

$database = new Database();
$db = $database->connect();
$auth = new Auth($db);

// Obtém os dados enviados (JSON)
$data = json_decode(file_get_contents("php://input"));

// Verifica qual a ação pretendida (login ou registo)
$action = $_GET['action'] ?? '';

if ($action == 'register') {
  if (!empty($data->nome) && !empty($data->email) && !empty($data->senha)) {
    if ($auth->register($data->nome, $data->email, $data->senha)) {
      http_response_code(201);
      echo json_encode(["message" => "Utilizador registado com sucesso."]);
    } else {
      http_response_code(500);
      echo json_encode(["message" => "Erro ao registar utilizador. Email pode já existir."]);
    }
  } else {
    http_response_code(400);
    echo json_encode(["message" => "Dados incompletos."]);
  }
} elseif ($action == 'login') {
  if (!empty($data->email) && !empty($data->senha)) {
    $user = $auth->login($data->email, $data->senha);
    if ($user) {
      http_response_code(200);
      echo json_encode([
        "message" => "Login bem-sucedido.",
        "user" => $user
      ]);
    } else {
      http_response_code(401);
      echo json_encode(["message" => "Email ou senha incorretos."]);
    }
  } else {
    http_response_code(400);
    echo json_encode(["message" => "Dados incompletos."]);
  }
} else {
  http_response_code(405);
  echo json_encode(["message" => "Ação não permitida."]);
}