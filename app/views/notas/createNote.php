<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create</title>
</head>
<body>
    <h2>Adicionar nota: </h2>
    <?php foreach ($erros as $erro): ?>
        <p><?= htmlspecialchars($erro) ?></p>
        <?php endforeach; ?>

    <form action="/notas/criar" method="POST">
    <label for="title">Titulo</label>
    <input type="text" name="title" id="title" value="<?= htmlspecialchars($title); ?>" required>
    <label for="note">Nota: </label>
    <textarea name="note" rows="5" required><?= htmlspecialchars($note) ?></textarea>

    <button type="submit">Enviar</button>

    </form>

    <br><br>
        <a href="/notas/exibirNotas">Voltar para notas</a>
    <br><br>
    <a href="/home/index">Voltar para home</a>
</body>
</html>