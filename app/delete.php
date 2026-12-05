<?php require_once __DIR__ . '/../database/config.php';  ?>

<?php 

$id = $_POST['id'];

$erros = [] ;

    if(!filter_var($id , FILTER_VALIDATE_INT)) {
            $erros[] = "Este id não é válido";
    } else if(!checkId($conexao, $id)) {
            $erros[] = "Não é possivel editar uma nota inexistente";
        }


if(empty($erros)) {
    $sql = "DELETE FROM diary WHERE id = :id ";

    $stmt = $conexao -> prepare($sql);

    $stmt -> bindParam(":id",$id);

    $stmt -> execute();
}

?>