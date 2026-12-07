<?php require_once __DIR__ . '/../repositories/Diary_Repository.php';  ?>
<?php require_once __DIR__ . '/login/verifica_user.php'; ?>
<?php 
$id = $_POST['id'] ?? '';
$erros = [] ;
?>
<?php if(!filter_var($id , FILTER_VALIDATE_INT)): ?>
    <script>window.alert("Este id não é válido->(string,float...)");
            window.location.href = "/select.php";
    </script>
    <?php exit(); ?>
<?php elseif(!(new DiaryRepository())->checkId($id)): ?>
    <script>
    window.alert("Não foi possivel encontrar este id");
    window.location.href = "/select.php";
    </script>
<?php exit() ?>
<?php endif; ?> 
    
<?php
if(empty($erros)) {
   (new DiaryRepository())->deleteNote($id);
    $_SESSION['success'] = "Nota excluida com sucesso";
    header("Location: /select.php");
    exit();
}

?>