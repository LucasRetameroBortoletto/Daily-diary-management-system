<?php require_once __DIR__ . '/login/verifica_user.php'; ?>
<?php 
require_once __DIR__. '/../repositories/Diary_Repository.php';

$notes = [];
    try {

        $notes = (new DiaryRepository())->selectAllNotes();
    } catch (PDOException $e) {
        echo "O banco de dados não conseguiu executar o pedido : " . $e->getMessage();
    } 

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diary home</title>
</head>
<body>
    <h1>Daily diary management system </h1>
    <?php if(isset($_SESSION['success'])): ?>
    <h2>
    --> <?php echo $_SESSION['success']; ?>
    <?php unset($_SESSION['success']); endif; ?>
    </h2>
    <h2> <a href="/create.php">Adicionar nota</a> </h2>
    <h2> <a href="/index.php">Voltar para home</a> </h2>
    <h3>Notas: </h3>
    <?php foreach($notes as $n): ?>
        <?php $date = new DateTime($n['updated_at']);?>
        <hr>
        <p>ID: <?= htmlspecialchars($n['id']) . " | " ?>Data: <?= htmlspecialchars($date->format('d/m/Y H:i')); ?></p>
        <p>Titulo: <?= htmlspecialchars($n['title']); ?></p>
        <p>Nota: <?= htmlspecialchars(mb_strimwidth($n['note'], 0 , 50 , "...")); ?></p>
        <form action="/delete.php" method="post">
            <input type="hidden" name="id" value="<?= htmlspecialchars($n['id']); ?>">
            <button type="submit" onclick="return window.confirm('Deseja memo excluir essa nota?')">Excluir</button>
        </form>
        <a href="/select_where.php?id=<?= htmlspecialchars($n['id']); ?>" >Ver nota</a>
        <a href="/update.php?id=<?= htmlspecialchars($n['id']); ?>">Editar</a>
    <?php endforeach ?>
</body>
</html>