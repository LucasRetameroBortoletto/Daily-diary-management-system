<?php require_once __DIR__ . '/login/verifica_user.php'; ?>
<?php require_once __DIR__ . '/../repositories/Diary_Repository.php'; ?>
<?php 
$id = $_GET['id'] ?? '';
$erros = []; //zera e cria a array erros
ini_set('display_errors', 1);
    if($_SERVER['REQUEST_METHOD'] === 'POST') {
        $title = $_POST['title'] ?? '';
        $note = $_POST['note'] ?? '';

        $title = trim((string) $title);
        $note = trim((string) $note);

            //Verificação de possiveis erros
            if(mb_strlen($title) < 3 || mb_strlen($title) > 120) {
            $erros[] = "Adicione um titulo válido"; 
            }
            if(mb_strlen($note) < 1) {
            $erros[] = "Adicione uma nota";
            }

            if(!filter_var($id , FILTER_VALIDATE_INT)) {
                $erros[] = "Este id não é válido (string,float...) . $id;";
            } else if(!(new DiaryRepository())->checkId($id)) {
                $erros[] = "Não foi possivel encontrar este id:" . $id;
            }     

        if(empty($erros)) {

            try {
                $objeto = new Diary($title,$note);
                (new DiaryRepository())->updateNote($id,$objeto);
                $_SESSION['success'] = "Nota editada com sucesso ID:". $id ;
                header("Location: /select.php");
                exit();
            } catch (PDOException $e) {
                $erros[] = "O banco de dados não conseguiu editar a nota: " .       $e->getMessage();
                
            }
        
        }
}

        //Para prencher os campos [inputs] ao abrir a pagina [GET]
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            if(!filter_var($id , FILTER_VALIDATE_INT)) {
                $erros[] = "Este id não é válido (string,float...) ". $id;
            } else if(!(new DiaryRepository())->checkId($id)) {
                $erros[] = "Não foi possivel encontrar este id:" . $id;
        } else {
            try {
            $noteGet = (new DiaryRepository())->selectNote($id);
            $title = $noteGet['title'];
            $note = $noteGet['note'];
            } catch (PDOException $e) {
                $erros[] = "O banco de dados não conseguiu editar a nota: " . $e->getMessage();
            }
        }
            
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update</title>
</head>
<body>
 
    <p>Editar nota: </p>
    <?php foreach ($erros as $erro): ?>
        <p><?= htmlspecialchars($erro) ?></p>
        <?php endforeach; ?>
    <?php if(!empty($erros)): ?>
        <a href="/select.php">Voltar para notas</a>
    <?php endif; ?>
    <p>id: <?= htmlspecialchars($id) ?></p>
    <form action="" method="POST">
    <label for="title">Titulo</label>
    <input type="text" name="title" id="title" value="<?= htmlspecialchars($title); ?>" required>

    <label for="note">Nota: </label>
    <textarea name="note" rows="5" required><?= htmlspecialchars($note); ?></textarea>

    <button type="submit">Enviar</button>

    </form>

    <?php if(empty($erros) && empty($_SESSION['success'])): ?>
        <br><br>
        <a href="/select.php">Voltar para notas</a>
    <?php endif; ?>
</body>
</html>

