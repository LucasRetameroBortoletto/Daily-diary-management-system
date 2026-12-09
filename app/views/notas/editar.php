<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update</title>
</head>
<body>
 
    <h2>Editar nota: </h2>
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
</body>
</html>
