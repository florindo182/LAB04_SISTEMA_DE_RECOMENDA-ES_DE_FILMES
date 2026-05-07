<?php

class Avaliacao
{
  private $db;
  private $table = "avaliacoes";

  public function __construct($db)
  {
    $this->db = $db;
  }

  public function salvar($utilizador_id, $filme_id, $nota, $comentario)
  {
    if ($nota < 1 || $nota > 5)
      return false;

    // Usamos VALUES(coluna) para evitar repetir parâmetros nomeados
    $query = "INSERT INTO " . $this->table . " (utilizador_id, filme_id, nota, comentario) 
              VALUES (:u_id, :f_id, :nota, :comentario)
              ON DUPLICATE KEY UPDATE 
              nota = VALUES(nota), 
              comentario = VALUES(comentario)";

    $stmt = $this->db->prepare($query);

    // Agora cada parâmetro aparece apenas UMA vez na query
    $stmt->bindParam(":u_id", $utilizador_id, PDO::PARAM_INT);
    $stmt->bindParam(":f_id", $filme_id, PDO::PARAM_INT);
    $stmt->bindParam(":nota", $nota, PDO::PARAM_INT);
    $stmt->bindParam(":comentario", $comentario, PDO::PARAM_STR);

    return $stmt->execute();
  }

  public function listarPorFilme($filme_id)
  {
    $query = "SELECT * FROM avaliacoes WHERE filme_id = :f_id ORDER BY data_avaliacao DESC"; // Adicionado ordenação

    $stmt = $this->db->prepare($query);
    $stmt->bindParam(":f_id", $filme_id, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }
}