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

    public function update($id,$dados): void //editar
    {
        $sql = "UPDATE diary SET title=:title,note=:note,updated_at=NOW() WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        
        $title = $dados['title'];
        $note = $dados['note'];

        $stmt -> bindParam(":title",$title);
        $stmt -> bindParam(":note",$note);
        $stmt -> bindParam(":id",$id);
        $stmt->execute();
    }

    public function selectNote($id): array | false //usado para verificar se o id existe ou para verNota completa
    {
        $sql = "SELECT id,title,note FROM diary WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        $stmt -> bindParam(":id",$id);
        $stmt -> execute();
        $selectNote = $stmt -> fetch(PDO::FETCH_ASSOC);
        return $selectNote;
    }

    public function deleteNote($id): void 
    {
        $sql = "DELETE FROM diary WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        $stmt -> bindParam(":id",$id);
        $stmt -> execute();
    }

}