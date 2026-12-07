<?php require_once __DIR__ . '/../../repositories/Users_Repository.php'; ?>

<?php 

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$erros = [];

$username = trim($username);
?>

<?php if($_SERVER['REQUEST_METHOD'] === 'GET'): ?> 
    <?php if(isset($_SESSION['primeiroLogin'])): ?> 
        <script>
            window.alert("<?= $_SESSION['primeiroLogin']; ?>")
        </script>
    <?php unset($_SESSION['primeiroLogin']); unset($_SESSION['primeiroAcesso']); ?>
<?php endif ?>
<?php endif ?>

<?php
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $checkUser = (new UsersRepository())->checkUsers($username);

    if(!$checkUser) { //testa se o usuario existe
        $erros[] = "Usuário ou senha incorretos";
    } else {
        $GetPassword=(new UsersRepository())->checkUsers($username)['password'];

        if(password_verify($password,$GetPassword)) {
            $password=''; $username='';
            $_SESSION['user_info'] = $checkUser;
            header("Location: /index.php");
            exit();
        } else {
            $erros[] = "Usuário ou senha incorretos";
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
    <h1>Logar usuário</h1>
    <?php foreach ($erros as $e): ?>
        <p><?= htmlspecialchars($e) ?></p>
    <?php endforeach; ?>
    <form action="" method="POST">
        <label for="username" id="username" name="username">Username: </label>
            <input type="text" name="username" id="username" value="<?= htmlspecialchars($username); ?>" required>
        
        <label for="password" name="password" id="password">Password: </label>
            <input type="password" name="password" id="password" value="<?= htmlspecialchars($password); ?>" required>
        
        <button type="submit">Logar</button>
    </form>
</body>
</html>