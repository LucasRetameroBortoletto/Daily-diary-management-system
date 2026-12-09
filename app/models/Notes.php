<?php 
require_once __DIR__ . '/../../config/Database.php';

class Notes {

    private $conn;

    public function __construct()
    {
        $this->conn=Database::getConexao();
    }
    
    
    public function createNote($dados): void  //cria uma nota
    {
        $sql = "INSERT INTO diary (title,note) VALUES (:title,:note)";
        $stmt = $this->conn->prepare($sql);

        $title = $dados['title'];
        $note = $dados['note'];

        $stmt -> bindParam(":title",$title);
        $stmt -> bindParam(":note",$note);
        $stmt->execute();
    }

    public function selectAllNotes(): array 
    {
        $sql = "SELECT * FROM diary ORDER BY updated_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $selectAllNotes = $stmt -> fetchAll(PDO::FETCH_ASSOC);
        return $selectAllNotes;
    }

}