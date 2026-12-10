<?php 
class userController extends Controller 
{

    public function cadastraUser()
    {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        $dados = [];
        $erros = [];
        $username = trim($username);

        if((new User())->userExists())
        {
            $_SESSION['success'] = "Um usuário já está cadastrado, faça login para acessar as anotações";
            header("Location: /user/login");
            exit();
        }

        if($_SERVER['REQUEST_METHOD'] === 'POST') 
        {

            if(mb_strlen($username) < 5 || mb_strlen($username) > 120) 
            {
                $erros[] = "O usuário precisa conter entre 5 e 120 caracteres";
            } else if(mb_strlen($password) < 5 ) 
            {
                $erros[] = "A senha precisa conter ao minímo 5 caracteres";
            }

                if(empty($erros)) 
                {
                    $hash_password = password_hash($password, PASSWORD_DEFAULT);
                    $dados = [
                        "hash_password"=>$hash_password,
                        "username"=>$username
                    ];

                    try 
                    {
                        (new User())->createUser($dados);
                        if($_SESSION['primeiroAcesso'])
                        {
                            header("Location: /user/login");
                            unset($_SESSION['primeiroAcesso']);
                            exit(); 
                        }

                    }catch (PDOException $e) 
                    {
                        $erros[] = "O banco de dados não conseguiu executar o pedido" . $e->getMessage();
                    }
           
           
                } else
                {
                    $dados = [
                        "erros"=>$erros
                    ];
                }
        }

        $this->carregarTemplate('/user/cadastraUser', $dados);


    }


    public function login()
    {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        $erros = [];
        $username = trim($username);

        if(!(new User())->userExists())
        {
            header("Location: /user/cadastraUser");
            exit();
        }

        try 
        {
            if($_SERVER['REQUEST_METHOD'] === 'POST') 
            {
                   $userInfo = (new User())->checkUser($username);

                    if ($userInfo && password_verify($password, $userInfo['password'])) 
                    {
                        $_SESSION['user_info'] = $userInfo;
                        header("Location: /home/index");
                        exit();
                    } else 
                    {
                        $erros[] = "Usuário ou senha incorretos";
                    }
            } 
        }catch(PDOException $e)
        {
            $_SESSION['errorDb'] = "Erro: ". $e->getMessage();
            header("Location: /error/errorDb");
            exit();
        }

        $dados = [
            "erros"=>$erros
        ];

        $this->carregarTemplate('/user/login', $dados);
        
    }

    public function logout()
    {
        $this->carregarTemplate('/user/logout');
    }



}

