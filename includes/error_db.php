 <?php session_start(); ?>
 <!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Erro conect db</title>
</head>
<body>
    <h1>Não foi possivel se conectar ao banco de dados</h1>
    
    <br>
    <?php $erro = $_SESSION['error_db'] ?? 'Erro desconhecido'; ?>
    <h2><?php echo htmlspecialchars($erro) ?></h2>
    <?php unset($_SESSION['error_db']); ?>
    <a href="/../index.php">Tentar conexão novamente</a>
</body>
</html>