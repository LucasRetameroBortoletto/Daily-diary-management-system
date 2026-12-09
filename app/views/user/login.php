<?php if(isset($_SESSION['success'])): ?>
    <script>
        window.alert("<?= htmlspecialchars($_SESSION['success']); ?>")
    </script>
<?php unset($_SESSION['success']); ?>
<?php endif; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h1>Logar usuário</h1>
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
        
        <button type="submit">Logar</button>
    </form>
</body>
</html>