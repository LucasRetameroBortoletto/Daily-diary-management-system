<?php 
    require_once __DIR__ . '/../login/verifica_user.php';
    require_once __DIR__ . '/../database/config.php';

    try {
    $sql = "SELECT * FROM diary";
    $stmt = $conexao -> query($sql);
    $stmt ->execute();

    $notes = $stmt -> fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        echo "O banco de dados não conseguiu executar o pedido : " . $e->getMessage();
    } 

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diary home</title>
</head>
<body>
    <h1>Daily diary management system </h1>
    <h2> <a href="/app/create.php">Adicionar nota</a> </h2>
    <h2> <a href="/index.php">Voltar para home</a> </h2>
    <h3>Notas: </h3>


    <?php foreach($notes as $n): ?>
        <hr>
        <p>ID: <?= htmlspecialchars($n['id']); ?></p>
        <p>Titulo: <?= htmlspecialchars($n['title']); ?></p>
        <p>Nota: <?= mb_strimwidth($n['note'], 0 , 30 , "..."); ?></p>
        <form action="/app/delete.php" method="post">
            <input type="hidden" name="id" value="<?= htmlspecialchars($n['id']); ?>">
            <button type="submit" onclick="return window.confirm('Deseja memo excluir essa nota?')">Excluir</button>
        </form>
        <a href="/app/select_where.php?id=<?= htmlspecialchars($n['id']); ?>" >Ver nota</a>
        <a href="/app/update.php?id=<?= htmlspecialchars($n['id']); ?>">Editar</a>
    <?php endforeach ?>
</body>
</html>