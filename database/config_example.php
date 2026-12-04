    <?php 

    session_start();

    //rename the file in "database" to "config.php" and fill in the database credentials below

    $host = '';
    $pass = '';
    $user = '';
    $dbname = '';

    try {
        $conexao = new PDO (
            "pgsql:host=$host;dbname=$dbname",
            $user,
            $pass,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
            ]
        );
        return $conexao;
    } catch (PDOException $e) {
            $_SESSION['error_db'] = "Erro: " . $e->getMessage();
            header("Location: /includes/error_db.php"); //leva o usuário a página de erro
            exit();
            }
    ?>