<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar</title>
</head>
<body>
    <h2>Cadastrar usuário</h2>
    <?php if(isset($erros)): ?>
    <?php foreach ($erros as $e): ?>
        <p><?= htmlspecialchars($e) ?></p>
    <?php endforeach; ?>
    <?php endif; ?>
    <form action="" method="POST">
        <label for="username" id="username" name="username">Username: </label>
            <input type="text" name="username" id="username" required>
        
        <label for="password" name="password" id="password">Password: </label>
            <input type="password" name="password" id="password" required>
        
        <button type="submit">Cadastrar</button>
        <br><br>
    </form>
</body>
</html>
<script>
    <?php if(!isset($erros)): ?>
    window.alert("Seja bem vindo, crie um usuário para prosseguir");
    <?php $_SESSION['primeiroAcesso']=true; ?>
    <?php endif; ?>
</script>