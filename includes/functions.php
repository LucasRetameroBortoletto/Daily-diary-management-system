<?php 


//Função para verificar se um id é existente ou não 
function checkId ($conexao, $id) {
    $sql = "SELECT EXISTS ( SELECT 1 FROM diary WHERE id = :id)";
    $stmt = $conexao -> prepare($sql);
    $stmt -> bindParam(":id",$id);
    $stmt -> execute();
    $check = (bool) $stmt->fetchColumn();
    return $check;
}

function checkUser ($conexao, $username) {
    $sql = "SELECT id, password, username FROM users WHERE username = :username";
    $stmt = $conexao -> prepare($sql);
    $stmt -> bindParam(":username", $username);
    $stmt -> execute();
    $user = $stmt -> fetch(PDO::FETCH_ASSOC);
    return $user; // fetch retorna false caso não exista
}

function fetchPassword($conexao, $id) {
    $sql = "SELECT password FROM users WHERE id = :id";
    $stmt = $conexao -> prepare($sql);
    $stmt -> bindParam(":id",$id);
    $stmt -> execute();
    $passwordCheck = $stmt -> fetch(PDO::FETCH_ASSOC);
    return $passwordCheck['password'] ?? false;
}
?>