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
?>