<?php

class Avaliacao{
    private $conn;
    private $table_name = "avaliacoes";

    // Atributos
    public $avaID;
    public $avaComentario;
    public $avaNota;
    public $avaDataAvaliacao;
    public $avaUsuID;
    public $avaProdID;
    public $avaLojID;

    // Construtor
    public function __construct($db){
        $this->conn = $db;
    }

    // Retorna todas as avaliações
    public function readAll(){
        $query = "SELECT a.*, u.usuNome AS usuarioNome, p.proNome AS produtoNome, l.lojNome AS lojaNome \n                  FROM " . $this->table_name . " a \n                  LEFT JOIN usuarios u ON a.avaUsuID = u.usuID \n                  LEFT JOIN produtos p ON a.avaProdID = p.proID \n                  LEFT JOIN lojas l ON a.avaLojID = l.lojID \n                  ORDER BY a.avaDataAvaliacao DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Criar nova avaliação
    public function create(){
        // Valida existência das chaves estrangeiras antes de inserir
        if (!$this->existsUsuario($this->avaUsuID) || !$this->existsProduto($this->avaProdID) || !$this->existsLoja($this->avaLojID)) {
            return false;
        }

        $query = "INSERT INTO " . $this->table_name . " (avaComentario, avaNota, avaDataAvaliacao, avaUsuID, avaProdID, avaLojID) VALUES (:avaComentario, :avaNota, NOW(), :avaUsuID, :avaProdID, :avaLojID)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':avaComentario', $this->avaComentario);
        $stmt->bindParam(':avaNota', $this->avaNota, PDO::PARAM_INT);
        $stmt->bindParam(':avaUsuID', $this->avaUsuID, PDO::PARAM_INT);
        $stmt->bindParam(':avaProdID', $this->avaProdID, PDO::PARAM_INT);
        $stmt->bindParam(':avaLojID', $this->avaLojID, PDO::PARAM_INT);

        if($stmt->execute()){
            $this->avaID = $this->conn->lastInsertId();
            return true;
        }

        return false;
    }

    // Retorna avaliações de um produto específico
    public function readByProduct($prodID){
        $query = "SELECT a.*, u.usuNome AS usuarioNome, p.proNome AS produtoNome, l.lojNome AS lojaNome \n                  FROM " . $this->table_name . " a \n                  LEFT JOIN usuarios u ON a.avaUsuID = u.usuID \n                  LEFT JOIN produtos p ON a.avaProdID = p.proID \n                  LEFT JOIN lojas l ON a.avaLojID = l.lojID \n                  WHERE a.avaProdID = :prodID \n                  ORDER BY a.avaDataAvaliacao DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':prodID', $prodID, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }

    // Retorna a média de notas de um produto
    public function averageByProduct($prodID){
        $query = "SELECT AVG(avaNota) as media FROM " . $this->table_name . " WHERE avaProdID = :prodID";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':prodID', $prodID, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? (float)$row['media'] : null;
    }

    // Ler avaliações para uma loja (inclui informações do produto quando houver)
    public function readByLoja($lojID){
        $query = "SELECT a.*, u.usuNome AS usuarioNome, p.proID AS produtoID, p.proNome AS produtoNome \n                  FROM " . $this->table_name . " a \n                  LEFT JOIN usuarios u ON a.avaUsuID = u.usuID \n                  LEFT JOIN produtos p ON a.avaProdID = p.proID \n                  WHERE a.avaLojID = :lojID \n                  ORDER BY a.avaDataAvaliacao DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':lojID', $lojID, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }

    // Média de avaliações para uma loja
    public function averageByLoja($lojID){
        $query = "SELECT AVG(avaNota) as media FROM " . $this->table_name . " WHERE avaLojID = :lojID";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':lojID', $lojID, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? (float)$row['media'] : null;
    }

    // Verifica se usuário já avaliou a loja
    public function hasUserReviewedLoja($usuID, $lojID){
        if (empty($usuID) || empty($lojID)) return false;
        $query = "SELECT COUNT(*) as c FROM " . $this->table_name . " WHERE avaUsuID = :usuID AND avaLojID = :lojID";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':usuID', $usuID, PDO::PARAM_INT);
        $stmt->bindParam(':lojID', $lojID, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row && $row['c'] > 0;
    }

    // Helpers para recuperar entidades relacionadas
    public function getUsuario($usuID){
        $query = "SELECT * FROM usuarios WHERE usuID = :usuID LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':usuID', $usuID, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getProduto($prodID){
        $query = "SELECT * FROM produtos WHERE proID = :prodID LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':prodID', $prodID, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getLoja($lojID){
        $query = "SELECT * FROM lojas WHERE lojID = :lojID LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':lojID', $lojID, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Verificações de existência para chaves estrangeiras
    private function existsUsuario($usuID){
        if (empty($usuID)) return false;
        $query = "SELECT COUNT(*) as c FROM usuarios WHERE usuID = :usuID";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':usuID', $usuID, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row && $row['c'] > 0;
    }

    private function existsProduto($prodID){
        if (empty($prodID)) return false;
        $query = "SELECT COUNT(*) as c FROM produtos WHERE proID = :prodID";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':prodID', $prodID, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row && $row['c'] > 0;
    }

    private function existsLoja($lojID){
        if (empty($lojID)) return false;
        $query = "SELECT COUNT(*) as c FROM lojas WHERE lojID = :lojID";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':lojID', $lojID, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row && $row['c'] > 0;
    }

    // Verifica se um usuário já avaliou um produto
    public function hasUserReviewed($usuID, $prodID){
        if (empty($usuID) || empty($prodID)) return false;
        $query = "SELECT COUNT(*) as c FROM " . $this->table_name . " WHERE avaUsuID = :usuID AND avaProdID = :prodID";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':usuID', $usuID, PDO::PARAM_INT);
        $stmt->bindParam(':prodID', $prodID, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row && $row['c'] > 0;
    }

    // Retorna uma avaliacao por ID
    public function getById($avaID){
        $query = "SELECT * FROM " . $this->table_name . " WHERE avaID = :avaID LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':avaID', $avaID, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Exclui uma avaliacao pelo ID
    public function delete($avaID){
        $query = "DELETE FROM " . $this->table_name . " WHERE avaID = :avaID";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':avaID', $avaID, PDO::PARAM_INT);
        return $stmt->execute();
    }

}

?>
