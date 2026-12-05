<?php 

    require_once __DIR__ . '/../database/config.php';

    $sql = "SELECT * FROM diary";
    $stmt = $conexao -> query($sql);
    $stmt ->execute();

    $notes = $stmt -> fetchAll(PDO::FETCH_ASSOC);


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
    <h2>Notas: </h2>


    <?php foreach($notes as $n): ?>
        <p>ID: <?= htmlspecialchars($n['id']); ?></p>
        <p>Titulo: <?= htmlspecialchars($n['title']); ?></p>
        <p>Nota: <?= mb_strimwidth($n['note'], 0 , 30 , "..."); ?></p>
        <form action="/app/delete.php" method="post">
            <input type="hidden" name="id" value="<?= htmlspecialchars($n['id']); ?>">
            <button type="submit">Excluir</button>
        </form>
        <a href="/app/select_where.php/<?= htmlspecialchars($n['id']); ?>" >Ver nota</a>
        <a href="/app/update.php?id=<?= htmlspecialchars($n['id']); ?>">Editar</a>
    <?php endforeach ?>
</body>
</html>