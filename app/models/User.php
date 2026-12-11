<?php

require_once __DIR__ . '/../../config/Database.php';


class User 
{

    private $conn;

    public function __construct()
    {
        $this->conn=Database::getConexao();
    }

    public function createUser($dados): void 
    {
        $sql = "INSERT INTO users (username, password) VALUES (:username, :password)";
        $username = $dados['username']; 
        $hash_password = $dados['hash_password'];
        $stmt = $this->conn-> prepare($sql);
        $stmt -> bindParam(":username", $username);
        $stmt -> bindParam(":password", $hash_password);
        $stmt -> execute();
    }

    public function userExists(): bool 
    {
        $sql = "SELECT EXISTS (SELECT 1 FROM users)";
        $stmt = $this->conn->query($sql);
        $checkBoll = (bool) $stmt -> fetch(PDO::FETCH_COLUMN);
        return $checkBoll;
    }

    public function checkUser($username): array|false 
    {
        $sql = "SELECT id, password, username FROM users WHERE username=:username";
        $stmt = $this->conn->prepare($sql);
        $stmt -> bindParam(":username",$username);
        $stmt -> execute();
        $checkUser = $stmt -> fetch(PDO::FETCH_ASSOC);
        return $checkUser;
    }


    public function changeUserInfo($id,$dados,string $tipo): void
    //usado para alterar senha e nome de usuario, muda conforma o parametro $tipo
    {
        $sql = "UPDATE users SET ".$tipo." = :".$tipo." WHERE id = :id";
        $stmt = $this->conn-> prepare($sql);
        $stmt -> bindParam(":".$tipo ,$dados);
        $stmt -> bindParam(":id",$id);
        $stmt -> execute();
    }


}