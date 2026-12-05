<?php 
require_once __DIR__ . '/../database/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../login/verifica_user.php';

$id = $_GET['id'] ?? '';
$erros = [];

//Verifica id
if(!filter_var($id , FILTER_VALIDATE_INT)) {
    $erros[] = "Este id não é válido (string,float...)" . $id;
} else if(!checkId($conexao, $id)) {
    $erros[] = "Não foi possivel encontrar este id:" . $id;
}


if(empty($erros)) {
    try {
        $sql = "SELECT id, title, note FROM diary WHERE id = :id";
        $stmt = $conexao -> prepare($sql);
        $stmt -> bindParam(":id",$id);
        $stmt -> execute();
        $note = $stmt -> fetch(PDO::FETCH_ASSOC);
}   catch (PDOException $e) {
        $erros[] = "O banco de dados não conseguiu executar o pedido: " . $e->getMessage();
                
    }

}

?>

<!DOCTYPE html>
<html lang="pt-BR"> 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver nota</title>
</head>
<body>
    <?php foreach ($erros as $e): ?>
        <p><?= htmlspecialchars($e); ?></p>
    <?php endforeach; ?>

    <?php if(empty($erros)): ?>
    <span>id: <?= htmlspecialchars($note['id']); ?></span>
    <a href="/app/select.php">Voltar para notas</a>
    <h1><?= htmlspecialchars($note['title']); ?></h1>
    <p> <?= htmlspecialchars($note['note']); ?></p>
    <?php endif; ?>

</body>
</html>

