<?php require_once __DIR__ . '/../database/config.php';  ?>
<?php require_once __DIR__ . '/../includes/functions.php'; ?>
<?php require_once __DIR__ . '/../login/verifica_user.php'; ?>
<?php 

$id = $_POST['id'];

$erros = [] ;

?>

<?php if(!filter_var($id , FILTER_VALIDATE_INT)): ?>
    <script>window.alert("Este id não é válido (string,float...)");
            window.location.href = "/app/select.php";
    </script>
    <?php exit(); ?>
<?php elseif(!checkId($conexao, $id)): ?>
    <script>window.alert("Não foi possivel encontrar este id");
            window.location.href = "/app/select.php";
    </script>
<?php exit() ?>
<?php endif; ?> 
    
        

<?php
if(empty($erros)) {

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

?>