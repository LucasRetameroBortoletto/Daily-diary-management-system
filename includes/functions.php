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
    
function deleteNote($conexao, $id) {
    try {
    $sql = "DELETE FROM diary WHERE id = :id ";
    $stmt = $conexao -> prepare($sql);
    $stmt -> bindParam(":id", $id);
    $stmt -> execute();

    echo '<script>
            alert("Nota excluída com sucesso");
            window.location.href = "/app/select.php";
          </script>';
    exit();
} catch (PDOException $e) {
    $mensagem = "O banco de dados não conseguiu excluir a nota: " . $e->getMessage();

    echo '<script>
            alert(' . json_encode($mensagem) . ');
            window.location.href = "/app/select.php";
          </script>';
    exit();
    }
}

function createNote($conexao, $title, $note) {
        $sql = "INSERT INTO diary (title,note) VALUES (:title, :note)";
        $stmt = $conexao ->prepare($sql);
        $stmt  -> bindParam(":title",$title);
        $stmt -> bindParam(":note", $note);
        $stmt -> execute();
}

function selectWhereNote($conexao, $id) {
        $sql = "SELECT id, title, note FROM diary WHERE id = :id";
        $stmt = $conexao -> prepare($sql);
        $stmt -> bindParam(":id",$id);
        $stmt -> execute();
        $note = $stmt -> fetch(PDO::FETCH_ASSOC);
        return $note;
}

function selectAllNotes($conexao){
    $sql = "SELECT * FROM diary";
    $stmt = $conexao -> query($sql);
    $stmt ->execute();

    $notes = $stmt -> fetchAll(PDO::FETCH_ASSOC);
    return $notes;
}

function updateNote($conexao, $id, $note, $title) {
            $sql = "UPDATE diary SET title = :title, note = :note WHERE id =:id";
            $stmt = $conexao ->prepare($sql);
            $stmt  -> bindParam(":title",$title);
            $stmt -> bindParam(":note", $note);
            $stmt -> bindParam(":id",$id);
            $stmt -> execute();
}
?>