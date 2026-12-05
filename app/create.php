<?php require_once __DIR__ . '/../database/config.php';?>
<?php require_once __DIR__ . '/../login/verifica_user.php'; ?>
<?php 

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
    
        if(empty($erros)) {
            $sql = "INSERT INTO diary (title,note) VALUES (:title, :note)";
            $stmt = $conexao ->prepare($sql);
            $stmt  -> bindParam(":title",$title);
            $stmt -> bindParam(":note", $note);

            try {
                $stmt -> execute();
                // header("Location/"); //futuramente etrara em outra tela para ver a nota em tela cheia
                // exit();
                $sucesso = 'Nota add com sucesso';
            } catch (PDOException $e) {
                $erros[] = "O banco de dados não conseguiu registrar a nota: " . $e->getMessage();
                
            }
            
        }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create</title>
</head>
<body>

    <p>Adicionar nota: </p>
    <?php foreach ($erros as $erro): ?>
        <p><?= htmlspecialchars($erro) ?></p>
        <?php endforeach; ?>
    <?php if(!empty($sucesso)): ?>
    <p><strong><?= $sucesso; ?></strong></p>
    <a href="/app/select.php">Voltar para notas</a>
    <br><br>
    <?php endif; ?>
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
    <br><br>
    <a href="/index.php">Voltar para home</a>
</body>
</html>

