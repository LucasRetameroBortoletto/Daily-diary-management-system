<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="/styles/home.css">
</head>
<body>
    <?php if(isset($_SESSION['success'])): ?>
        <script>
            window.alert("<?= $_SESSION['success']; ?>")
        </script>
    <?php endif; unset($_SESSION['success']); ?>
    <nav>
        <ul>
            <li><a href="/user/logout">Logout</a></li>
            <li><a href="/notas/criar">Add nota</a></li>
            <li><a href="/notas/exibirNotas">Ver notas</a></li>
            <li><a href="/user/alterarSenha">Alterar senha</a></li>
            <li><a href="/user/alterarUsuario">Alterar nome de usuario</a></li>
        </ul>
    </nav>
</body>
</html>
