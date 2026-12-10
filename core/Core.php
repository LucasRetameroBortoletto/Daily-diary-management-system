<?php 
//Desenho da URL 
//Exm: www.siteexemplo.com/noticias/entretenimentos/raio-...
//--> noticias (classe), entretenimento(função),raio(parametro) 

class Core {

    public function __construct()
    {
        $this->run(); //automaticamente na instancia o método run é chamado
    }

    public function run()
    {
        $parametros=array();//declarando $parametros para evitar Warning em call_user_func_array

                                
        if(isset($_GET['pag'])) //verificando se a url possui algo
        {
            $url = $_GET['pag']; //captura oque vem depois do dominio 
        }

        //possui informação após dominio www.sitex.com/classe/função/parametro
        if(!empty($url))
        {

            $url = explode('/', $url); // divide|quebra em a url em pedaços, a divisao de cada pedaço se da pelas barras, devolvendo um array 
            
            $controller = $url['0'].'Controller';//noticiaController

            array_shift($url); //array shift remove a primeira posição da array {nesse caso retirando controller}, após isso a função reordena a lista

            //se o usuario apenas mandou funcao
            if(isset($url['0']) && !empty($url[0]))
            {
                $metodo = $url['0'];
                array_shift($url);
            } else //enviou apenas a classe, sem o metodo 
            {
                $metodo = 'index';
            }

            //verificando se ainda tem algo na url, se tiver oque sobra é apenas parâmetros
            if(count($url) > 0) 
            {
                $parametros = $url;
            }

        } else //www.sitex.com/
        {
            if(isset($_SESSION['user_info']))
            {
                $controller = 'home'.'Controller'; //quando o caminho é indefinido passamos na instancia um caminho padrao, no caso levando para pagina de erro do site
                $metodo = 'index';
            }else //se o usuario nao estiver logado, é automaticamente redirecionado para tela de login
            {
                $controller = 'user'.'Controller';
                $metodo = 'login';
            }
            
        }

        //verificando se o caminho e o metodo passado na url realmente existe {Tratando erro}
        $caminho = __DIR__ . '/../app/'.$controller.'.php';
        if(!file_exists($caminho) && !method_exists($controller,$metodo))
        {
            $controller = 'errorController'; //quando o caminho é indefinido passamos na instancia um caminho padrao, no caso levando para pagina home do site
            $metodo = 'errorUrl';
        }

        if(Auth::verifyUser($controller, $metodo)) //verifica se o usuario esta autenticado e tem permissão para prosseguir em determinadas paginas
        {
            $c = new $controller; //instanciando a classe[esta é variavel, e muda dependendo da qual o usuario digitar]
            call_user_func_array(array($c,$metodo), $parametros);
        } else 
        {
            header("Location: /user/login");
            exit();
        }
    }
}