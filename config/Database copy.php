<?php 
class Database {

    private static $instancia;

    private function __construct(){}

    public static function getConexao() 
    {   

        if(!isset(self::$instancia))
        {
            $dbname = '';
            $user = '';
            $pass = '';
            $host = '';

            try
            {
                self::$instancia = new PDO(
                    'pgsql:dbname='.$dbname.';port=5432;host='.$host,
                    $user,
                    $pass,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
                    ]
               );
            }catch(PDOException $e)
            {
                header("Location: /error/errorDb");
                $_SESSION['errorDb'] = "ERRO: ". $e->getMessage();
                exit();
            } 
        }   

        return self::$instancia;

    }

}