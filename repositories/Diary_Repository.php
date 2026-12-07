<?php 
require_once __DIR__ . '/../models/Diary.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../interfaces/Diary_Interface.php';

class DiaryRepository implements DiaryInterface {

    private $conn;

    public function __construct()
    {
        $this->conn = Database::getConn();
    }


    public function checkId($id): bool //verifica se o id existe
    {
        $sql = "SELECT EXISTS (SELECT 1 FROM diary WHERE id = :id)";
        $stmt = $this->conn -> prepare($sql);
        $stmt -> bindParam(":id",$id);
        $stmt -> execute();
        $checkId = $stmt->fetchColumn();
        return (bool) $checkId;
    }

    public function createNote($Diary): void 
    {
        $sql = "INSERT INTO diary (title,note) VALUES (:title,:note)";
        $stmt = $this->conn->prepare($sql);

        $title = $Diary->getTitle();
        $note = $Diary->getNote();

        $stmt -> bindParam(":title",$title);
        $stmt -> bindParam(":note",$note);
        $stmt->execute();
    }
    public function updateNote($id, $Diary): void
    {
        $sql = "UPDATE diary SET title=:title,note=:note,updated_at=NOW() WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        
        $title = $Diary->getTitle();
        $note = $Diary->getNote();

        $stmt -> bindParam(":title",$title);
        $stmt -> bindParam(":note",$note);
        $stmt -> bindParam(":id",$id);
        $stmt->execute();

    }
    public function deleteNote($id): void 
    {
        $sql = "DELETE FROM diary WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        $stmt -> bindParam(":id",$id);
        $stmt -> execute();
    }
    public function selectNote($id): array
    {
        $sql = "SELECT id,title,note FROM diary WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        $stmt -> bindParam(":id",$id);
        $stmt -> execute();
        $selectNote = $stmt -> fetch(PDO::FETCH_ASSOC);
        return $selectNote;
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