<?php require_once __DIR__ . '/../database/config.php'; ?>
<?php require_once __DIR__ . '/../includes/functions.php'; ?>

<?php 

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$erros = [];



if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $checkUser = checkUser($conexao, $username);

    if(!$checkUser) {
        $erros[] = "Este usuário não existe!!";
    } else {
        if($checkUser['password'] == $password) {
            unset($password); unset($username);
            $_SESSION['user_info'] = $checkUser;
            header("Location: /index.php");
        } else {
            $erros[] = "A senha está incorreta!!";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <?php foreach ($erros as $e): ?>
        <p><?= $e ?></p>
    <?php endforeach; ?>
    <form action="" method="POST">
        <label for="username" id="username" name="username">Username: </label>
            <input type="text" name="username" id="username" value="<?= $_POST['username']; ?>">
        
        <label for="password" name="password" id="password">Password: </label>
            <input type="password" name="password" id="password" value="<?= $_POST['password']; ?>">
        
        <button type="submit">Logar</button>
    </form>
</body>
</html>