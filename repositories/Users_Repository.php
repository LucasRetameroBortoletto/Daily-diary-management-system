<?php
require_once __DIR__ . '/../models/Users.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../interfaces/Users_Interface.php';


class UsersRepository implements UsersInterface {

    private $conn;


    public function __construct()
    {
        $this->conn = Database::getConn(); 
    }

    public function fetchPassword($id): string|false //retorna a senha do usuario
    {
        $sql = "SELECT password FROM users WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        $stmt -> bindParam(":id",$id);
        $stmt -> execute();
        $fetchPassword = $stmt -> fetch(PDO::FETCH_ASSOC);
        return $fetchPassword['password'] ?? false;
    }
    public function checkUsers($username): array|false //usada para testar se o username ja está em uso [traz o username do usuario]
    {
        $sql = "SELECT id, password, username FROM users WHERE username=:username";
        $stmt = $this->conn->prepare($sql);
        $stmt -> bindParam(":username",$username);
        $stmt -> execute();
        $checkUser = $stmt -> fetch(PDO::FETCH_ASSOC);
        return $checkUser;
    }
    public function changPassword($id, $objeto): void
    {
        $sql = "UPDATE users SET password = :password WHERE id = :id";
        $stmt = $this->conn-> prepare($sql);
        $stmt -> bindParam(":password",$objeto);
        $stmt -> bindParam(":id",$id);
        $stmt -> execute();
    }
    public function createUser($objeto): void
    {
        $sql = "INSERT INTO users (username, password) VALUES (:username, :password)";

        $username = $objeto->getUsername(); 
        $hash_password = $objeto->getPassword();

        $stmt = $this->conn-> prepare($sql);
        $stmt -> bindParam(":username", $username);
        $stmt -> bindParam(":password", $hash_password);
        $stmt -> execute();
    }

    public function checkQtdUser(): bool //retorna apenas se existe algum cadastro de usuarios no banco de dados
    {
        $sql = "SELECT EXISTS (SELECT 1 FROM users)";
        $stmt = $this->conn->query($sql);
        $checkBoll = (bool) $stmt -> fetch(PDO::FETCH_COLUMN);
        return $checkBoll;
    }
}