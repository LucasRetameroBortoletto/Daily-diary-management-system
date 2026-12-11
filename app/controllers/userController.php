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
                        $_SESSION['user_info'] = [
                            "id" => $userInfo['id'],
                            "username"=>$userInfo['username']
                        ];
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


    public function alterarSenha()
    {
        $senhaAtual = $_POST['senhaAtual'] ?? '';
        $novaSenha1 = $_POST['novaSenha1'] ?? '';
        $novaSenha2 =  $_POST['novaSenha2'] ?? '';
        $id = $_SESSION['user_info']['id'] ?? '';
        $erros = [];

        if($_SERVER['REQUEST_METHOD'] === 'POST')
        {
            $userDados = (new User())->checkUser($_SESSION['user_info']['username']);
            $password = $userDados['password']; //captura a senha do usuario logado

            if(!password_verify($senhaAtual, $password))
            {
                $erros[] = "Verifique a senha atual";
            } elseif(mb_strlen($novaSenha1) < 5 || mb_strlen($novaSenha2) < 5)
            {
                $erros[] = "Nova senha deve ter ao minimo 5 caracteres";
            }elseif($novaSenha1 !== $novaSenha2)
            {
                $erros[] = "Verifique novaSenha[#]";
            }


            if(empty($erros)) 
            {
                $hash_password = password_hash($novaSenha1, PASSWORD_DEFAULT);
                try 
                {
                (new User())->changeUserInfo($_SESSION['user_info']['id'],$hash_password, 'password');
                $_SESSION['success']= "Senha alterada com sucesso";
                header("Location: /home/index");
                exit();
                } catch (PDOException $e) {
                    $erros[] = "O banco de dados não conseguiu executar o pedido" . $e ->getMessage();
                }
            }

        }
        $dados = [
            "erros" => $erros
        ];

        $this->carregarTemplate('/user/alterarSenha', $dados);
    }

    public function alterarUsuario()
    {
        $usuarioAtual = $_POST['usuarioAtual'] ?? '';
        $novoUsuario1 = $_POST['novoUsuario1'] ?? '';
        $novoUsuario2 =  $_POST['novoUsuario2'] ?? '';
        $erros = [];

        $usuarioAtual = trim($usuarioAtual);
        $novoUsuario1 = trim($novoUsuario1);
        $novoUsuario2 = trim($novoUsuario2);

        if($_SERVER['REQUEST_METHOD'] === 'POST')
        {
            $userDados = (new User())->checkUser($_SESSION['user_info']['username']);
            $username = $userDados['username']; //captura a senha do usuario logado

            if($usuarioAtual !== $username)
            {
                $erros[] = "Verifique o usuario atual";
            } elseif(mb_strlen($novoUsuario1) < 5 || mb_strlen($novoUsuario1) > 120)
            {
                $erros[] = "Novo usuario deve ter ao minimo 5 e no maximo 120 caracteres";
            }elseif($novoUsuario1 !== $novoUsuario2)
            {
                $erros[] = "Verifique novo usuario[#]";
            }


            if(empty($erros)) 
            {
                try 
                {
                (new User())->changeUserInfo($_SESSION['user_info']['id'],$novoUsuario1, 'username');
                $_SESSION['success']= "Usuario alterado com sucesso";
                $_SESSION['user_info']['username'] = $novoUsuario1; // mantém a sessão sincronizada
                header("Location: /home/index");
                exit();
                } catch (PDOException $e) {
                    $erros[] = "O banco de dados não conseguiu executar o pedido" . $e ->getMessage();
                }
            }

        }
        $dados = [
            "erros" => $erros
        ];

        $this->carregarTemplate('/user/alterarUsuario', $dados);
    }




}

