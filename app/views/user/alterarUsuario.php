<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alterar senha: </title>
</head>
<body>
    <?php if(isset($erros)): ?>
    <?php foreach ($erros as $e): ?>
        <p><?= htmlspecialchars($e); ?></p>
    <?php endforeach; ?>
    <?php endif; ?>

    <form action="/user/alterarUsuario" method="POST">
    <label for="usuarioAtual" >usuario atual:</label>
    <input type="text" name="usuarioAtual" required>
    <br><br>
    <label for="novoUsuario1">Novo usuario: </label>
    <input type="text" name="novoUsuario1" required>

    <label for="novaUsuario2">Confirme novo usuario: </label>
    <input type="text" name="novoUsuario2" required>
        <br><br>
    <button type="submit">Salvar</button>
    </form>
    <a href="/home/index">Voltar para home</a>
</body>
</html>