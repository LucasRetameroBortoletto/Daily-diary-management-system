<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>errorDb</title>
</head>
<body>
    <h2>Hmmm... Parece que não foi possivel estabelecer uma conexao com o banco de dados</h2>
     <h2><?= htmlspecialchars($_SESSION['errorDb']); unset($_SESSION['errorDb']);?></h2>
    <a href="">Tentar novamente (clique aqui, não recarregue a pagina)</a>
</body>
</html>