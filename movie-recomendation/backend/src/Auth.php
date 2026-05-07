<?php

class Auth
{
  private $db;
  private $table = "utilizadores";

  public function __construct($db)
  {
    $this->db = $db;
  }

  // Registo de Utilizador
  public function register($nome, $email, $senha)
  {
    $query = "INSERT INTO " . $this->table . " (nome, email, senha) VALUES (:nome, :email, :senha)";
    $stmt = $this->db->prepare($query);

    // Encriptar a senha
    $senha_hash = password_hash($senha, PASSWORD_BCRYPT);

    $stmt->bindParam(":nome", $nome);
    $stmt->bindParam(":email", $email);
    $stmt->bindParam(":senha", $senha_hash);

    if ($stmt->execute()) {
      return true;
    }
    return false;
  }

  // Login de Utilizador
  public function login($email, $senha)
  {
    $query = "SELECT id, nome, email, senha FROM " . $this->table . " WHERE email = :email";
    $stmt = $this->db->prepare($query);
    $stmt->bindParam(":email", $email);
    $stmt->execute();

    $user = $stmt->fetch();

    if ($user && password_verify($senha, $user['senha'])) {
      // Removemos a senha do array antes de retornar
      unset($user['senha']);
      return $user;
    }
    return false;
  }
}