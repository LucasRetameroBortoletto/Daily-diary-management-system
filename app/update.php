<?php require_once __DIR__ . '/../database/config.php';?>
<?php require_once __DIR__ . '/../includes/functions.php'; ?>
<?php require_once __DIR__ . '/../login/verifica_user.php'; ?>

<?php 

$id = $_GET['id'];

$erros = []; //zera e cria a array erros
$sucesso = '';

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
            } else if(!checkId($conexao, $id)) {
                $erros[] = "Não foi possivel encontrar este id:" . $id;
}

    
        if(empty($erros)) {
            $sql = "UPDATE diary SET title = :title, note = :note WHERE id = :id";

            $stmt = $conexao ->prepare($sql);

            $stmt  -> bindParam(":title",$title);
            $stmt -> bindParam(":note", $note);
            $stmt -> bindParam(":id",$id);

            try {
                $stmt -> execute();
                // header("Location/"); //futuramente etrara em outra tela para ver a nota em tela cheia
                // exit();
                $sucesso = 'Nota editada com sucesso';
            } catch (PDOException $e) {
                $erros[] = "O banco de dados não conseguiu editar a nota: " .       $e->getMessage();
                
            }
            
        }
}
        //Ao abrir a pagina
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            if(!filter_var($id , FILTER_VALIDATE_INT)) {
                $erros[] = "Este id não é válido (string,float...) ". $id;
            } else if(!checkId($conexao, $id)) {
                $erros[] = "Não foi possivel encontrar este id:" . $id;
        } else {
            try {
            $sql = "SELECT id, title, note FROM diary WHERE id = :id"; 
            $stmt = $conexao -> prepare($sql);
            $stmt -> bindParam(":id",$id);
            $stmt -> execute();
            $noteGet = $stmt -> fetch(PDO::FETCH_ASSOC);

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
        <a href="/app/select.php">Voltar para notas</a>
    <?php endif; ?>
    <?php if(!empty($sucesso)): ?>
    <p><?= $sucesso; ?></p>
    <a href="/app/select.php">Voltar para notas</a>
    <?php endif; ?>
    <p>id: <?= htmlspecialchars($id) ?></p>
    <form action="" method="POST">
    <label for="title">Titulo</label>
    <input type="text" name="title" id="title" value="<?= htmlspecialchars($title); ?>" required>

    <label for="note">Nota: </label>
    <input type="text" name="note" id="note" value="<?= htmlspecialchars($note); ?>"
    required>

    <button type="submit">Enviar</button>

    </form>

    <?php if(empty($erros) && empty($sucesso)): ?>
        <br><br>
        <a href="/app/select.php">Voltar para notas</a>
    <?php endif; ?>
</body>
</html>

