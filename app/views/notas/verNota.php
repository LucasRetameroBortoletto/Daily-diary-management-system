<!DOCTYPE html>
<html lang="pt-BR"> 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver nota</title>
</head>
<body>
    <?php if(isset($erros)): ?>
    <?php foreach ($erros as $e): ?>
        <p><?= htmlspecialchars($e); ?></p>
    <?php endforeach; ?>
    <?php endif; ?>

    <?php if(empty($erros)): ?>
    <span>id: <?= htmlspecialchars($id); ?></span>
    <a href="/notas/exibirNotas">Voltar para notas</a>
    <h1><?= htmlspecialchars($title); ?></h1>
    <p> <?= nl2br(htmlspecialchars($note)); ?></p>
    <?php endif; ?>

</body>
</html>