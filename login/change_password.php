<?php 

require_once __DIR__ . '/../database/config.php';
require_once __DIR__ . '/../login/verifica_user.php';
require_once __DIR__ . '/../includes/functions.php';

$senhaAtual = $_POST['senhaAtual'] ?? '';
$novaSenha1 = $_POST['novaSenha1'] ?? '';
$novaSenha2 =  $_POST['novaSenha2'] ?? '';
$id = $_SESSION['user_info']['id'] ?? '';

$erros = [];
$sucesso = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') 
{
    $password = fetchPassword($conexao, $_SESSION['user_info']['id']);

    if(!password_verify($senhaAtual, $password)) {
        $erros[] = "Verifique a senha atual";
    } else {
        if($novaSenha1 !== $novaSenha2) {
            $erros[] = "Verifique [nova senha#]";
        } elseif(mb_strlen($novaSenha1) < 5 || mb_strlen($novaSenha2) < 5) {
            $erros[] = "A nova senha deve ter ao mínimo 5 caracteres";
        }
    }

    if(empty($erros)) {
        $hash_password = password_hash($novaSenha1, PASSWORD_DEFAULT);
        try {
        $sql = "UPDATE users SET password = :password WHERE id = :id";
        $stmt = $conexao -> prepare($sql);
        $stmt -> bindParam("password",$hash_password);
        $stmt -> bindParam(":id",$id);
        $stmt -> execute();

        $sucesso = "Senha atualizada com sucesso";
        } catch (PDOException $e) {
            $erros[] = "O banco de dados não conseguiu executar o pedido" . $e ->getMessage();
        }
    }

}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alterar senha: </title>
</head>
<body>
    <?php foreach ($erros as $e): ?>
        <p><?= htmlspecialchars($e); ?></p>
    <?php endforeach; ?>

    <?php if(!empty($sucesso)): ?>
        <p><?= htmlspecialchars($sucesso); ?></p>
        <?php unset($novaSenha1);unset($senhaAtual);unset($novaSenha2); ?>
    <?php endif; ?>
    <form action="" method="POST">
    <label for="senhaAtual" id="senhaAtual">Senha atual</label>
    <input type="password" name="senhaAtual" id="senhaAtual" value="<?= htmlspecialchars($senhaAtual); ?>">
    <br><br>
    <label for="novaSenha1">Nova senha: </label>
    <input type="password" name="novaSenha1" value="<?= htmlspecialchars($novaSenha1); ?>">

    <label for="novaSenha2">Confirme nova senha: </label>
    <input type="password" name="novaSenha2" value="<?= htmlspecialchars($novaSenha2); ?>">
        <br><br>
    <button type="submit">Salvar</button>
    </form>
    <a href="/index.php">Voltar para home</a>
</body>
</html>