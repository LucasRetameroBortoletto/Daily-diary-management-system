<?php 

require_once __DIR__ . '/../database/config.php';

require_once __DIR__ . '/../includes/functions.php';

require_once __DIR__ . '/../login/verifica_user.php';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$erros = [];
$sucesso = '';

$username = trim($username);


if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $checkUser = checkUser($conexao, $username);

    if(mb_strlen($username) < 5 || mb_strlen($username) > 120) {
        $erros[] = "O usuário precisa conter entre 5 e 120 caracteres";
    } else if(mb_strlen($password) < 5 ) {
        $erros[] = "A senha precisa conter ao minímo 5 caracteres";
    }

    if($checkUser !== false) {
        $erros[] = "Este usuário já existe";
    } else {

        if(empty($erros)) {
            $hash_password = password_hash($password, PASSWORD_DEFAULT);

            try {
                $sql = "INSERT INTO users (username, password) VALUES (:username, :password)";
                $stmt = $conexao -> prepare($sql);
                $stmt -> bindParam(":username", $username);
                $stmt -> bindParam(":password", $hash_password);
                $stmt -> execute();

                $sucesso = "Usuário criado com sucesso";
            }   catch (PDOException $e) {
                    $erros[] = "O banco de dados não conseguiu executar o pedido" . $e->getMessage();
                }
        }
    }
} 
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar</title>
</head>
<body>
    <h1>Cadastrar usuário</h1>
    <?php foreach ($erros as $e): ?>
        <p><?= htmlspecialchars($e) ?></p>
    <?php endforeach; ?>
    <?php if(!empty($sucesso)): ?>
        <?php $password='';$username=''; ?>
        <p><?= htmlspecialchars($sucesso); ?></p>
        <a href="/login/login.php">Ir para login</a>
    <?php endif; ?>
    <form action="" method="POST">
        <label for="username" id="username" name="username">Username: </label>
            <input type="text" name="username" id="username" value="<?= htmlspecialchars($username); ?>" required>
        
        <label for="password" name="password" id="password">Password: </label>
            <input type="password" name="password" id="password" value="<?= htmlspecialchars($password); ?>" required>
        
        <button type="submit">Cadastrar</button>
        <br><br>
        <a href="/index.php">Voltar para home</a>
    </form>
</body>
</html>
