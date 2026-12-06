<?php require_once __DIR__ . '/../config/Database.php';?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <style>
        nav ul {
            display: flex;
            list-style: none;
            gap: 20px;
        }

    </style>
</head>
<body>
    <h1>Daily diary management system </h1>
    <nav>
        <ul>
            <li><a href="/logout.php">Logout</a></li>
            <li><a href="/create.php">Add nota (implementado)</a></li>
            <li><a href="/select.php">Ver notas (implementado)</a></li>
            <li><a href="/login/cadastra_user.php">Cadastrar usuário</a></li>
            <li><a href="/login/change_password.php">Alterar senha</a></li>
        </ul>
    </nav>
</body>
</html>