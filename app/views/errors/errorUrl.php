<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>errorDb</title>
</head>
<body>
    <h2>Hmmm... Parece que esse caminho não existe</h2>
    <?php if(isset($_SESSION['user_info'])): ?>
        <a href="/home/index">Ir para home</a>
    <?php else: ?>
       <a href="/user/login">Fazer login</a>
    <?php endif; ?>
</body>
</html>