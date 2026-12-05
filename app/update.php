<?php require_once __DIR__ . '/../database/config.php';?>
<?php require_once __DIR__ . '/../includes/functions.php'; ?>

<?php 

$id = $_GET['id'];
$title = $_POST['title'] ?? '';
$note = $_POST['note'] ?? '';
$erros = []; //zera e cria a array erros
$sucesso = '';

    if($_SERVER['REQUEST_METHOD'] === 'POST') {
        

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
            $erros[] = "Este id não é válido";
            } else if(!checkId($conexao, $id)) {
                $erros[] = "Não é possivel editar uma nota inexistente";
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
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update</title>
</head>
<body>

    <p>Adicionar nota: </p>
    <?php foreach ($erros as $erro): ?>
        <p><?= htmlspecialchars($erro) ?></p>
        <?php endforeach; ?>
    <?php if(!empty($sucesso)): ?>
    <p><?= $sucesso; ?></p>
    <?php endif; ?>
    <form action="" method="POST">
    <label for="title">Titulo</label>
    <input type="text" name="title" id="title" value="<?= htmlspecialchars($title); ?>" required>

    <label for="note">Nota: </label>
    <input type="text" name="note" id="note" value="<?= htmlspecialchars($note); ?>"
    required>

    <button type="submit">Enviar</button>

    </form>
</body>
</html>

