    <?php 

    session_start();

    //renomeie o arquivo em "database" para config.php e preencha com as credenciais do banco abaixo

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