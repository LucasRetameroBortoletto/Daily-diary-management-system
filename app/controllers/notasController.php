<?php 
class notasController extends Controller 
{

    public function criar() 
    {   
        $title = $_POST['title'] ?? '';
        $note = $_POST['note'] ?? '';
        $erros = [] ?? ''; //zera e cria a array erros

        if($_SERVER['REQUEST_METHOD'] === 'POST') 
        {
            $title = trim((string) $title);
            $note = trim((string) $note);

                //Verificação de possiveis erros
            if(mb_strlen($title) < 3 || mb_strlen($title) > 120) 
            {
               $erros[] = "Adicione um titulo válido"; 
            }
            if(mb_strlen($note) < 1) {
                $erros[] = "Adicione uma nota";
            }
            if(empty($erros)) {
                try {
                    $dados['title'] = $title;
                    $dados['note'] = $note;

                    (new Notes())->createNote($dados);
                    $_SESSION['success'] = "Nota criada com sucesso";
                    header("Location: /notas/exibirNotas");
                    exit();
                }catch (PDOException $e) {
                    $erros[] = "O banco de dados não conseguiu registrar a nota: " . $e->getMessage();    
                }    
            }
        
        }

        $dados['erros'] = $erros;
        $dados['title'] = $title;
        $dados['note'] = $note; //os extract transformara em variaveis no carregarViewsNoTemplate
                
        $this->carregarTemplate('notas/createNote',$dados);
    }

    //relatorio de todas as notas
    public function exibirNotas() 
    {   
        $dados = [] ;
        try 
        {
           $dados = (new Notes())->selectAllNotes();
        } catch (PDOException $e) 
        {
            echo "O banco de dados não conseguiu executar o pedido : " . $e->getMessage();
        } 

        $this->carregarTemplate('notas/exibirNotas',['dados'=> $dados]); //como o extract só desempacota o primeiro nivel do array, podemos colocar dados (array) dentro de outro array, assim nas views $dados continua sendo um array completo
    }

    
    public function editar($id)
    {   
        $title = $_POST['title'] ?? '';
        $note = $_POST['note'] ?? '';
        $erros = []; //zera e cria a array erros
        $dados = [];
        ini_set('display_errors', 1);

        //Para prencher os campos [inputs] ao abrir a pagina [GET]
        if ($_SERVER['REQUEST_METHOD'] === 'GET') 
        {
            if(!filter_var($id , FILTER_VALIDATE_INT)) 
            {
                $_SESSION['success'] = "Este id não é válido (string,float...)-->edição id:". $id;
                header("Location: /notas/exibirNotas");
                exit();
            } else if(!(new Notes())->selectNote($id)) 
            {   
                $_SESSION['success'] = "Não foi possivel encontrar este id:" . $id. "-->edição";
                header("Location: /notas/exibirNotas");
                exit();
                
            } else 
            {
                try 
                {
                $noteGet = (new Notes())->selectNote($id);

                $title = $noteGet['title'];
                $note = $noteGet['note'];

                } catch (PDOException $e) {
                    $erros[] = "O banco de dados não conseguiu extrair informações da nota: " . $e->getMessage();
                }
            }
            
        }
        
        //Quando usuario clica em salvar alterações
        if($_SERVER['REQUEST_METHOD'] === 'POST') 
        {
            $title = $_POST['title'] ?? '';
            $note = $_POST['note'] ?? '';

            $title = trim((string) $title);
            $note = trim((string) $note);

            //Verificação de possiveis erros
            if(mb_strlen($title) < 3 || mb_strlen($title) > 120) 
            {
                $erros[] = "Adicione um titulo válido"; 
            }
            if(mb_strlen($note) < 1) 
            {
                $erros[] = "Adicione uma nota";
            }
   
            if(!filter_var($id , FILTER_VALIDATE_INT)) 
            {
                $erros[] = "Este id não é válido (string,float...)-->edição id:". $id;
            } else if(!(new Notes())->selectNote($id)) 
            {
                $erros[] = "Não foi possivel encontrar este id:" . $id. "-->edição";
            }     

            if(empty($erros)) 
            {
                $dados = [ //armazena as informações de formulario em um array
                    "title"=>$title,
                    "note"=>$note
                ];

                try 
                {
                    (new Notes())->update($id,$dados);
                    $_SESSION['success'] = "Nota editada com sucesso ID:". $id ;
                    header("Location: /notas/exibirNotas");
                    exit();
                } catch (PDOException $e) {
                    $erros[] = "O banco de dados não conseguiu editar a nota: " .       $e->getMessage();   
                }
        
            }
        }

        $dados['erros'] = $erros;
        $dados['title'] = $title;
        $dados['note'] = $note;
        $dados['id'] = $id;

        $this->carregarTemplate('/notas/editar', $dados);
    }


    public function verNota($id)
    {
        $erros = [];
        $dados = [];

        //Verifica id
        if(!filter_var($id , FILTER_VALIDATE_INT)) 
        {
            $erros[] = "Este id não é válido (string,float...)-->edição id:". $id;
        } else if(!(new Notes())->selectNote($id)) 
        {
            $erros[] = "Não foi possivel encontrar este id:" . $id. "-->edição";
        }

        if(empty($erros)) 
        {
            try 
            {
            $dados = (new Notes())->selectNote($id);
            }catch (PDOException $e) 
            {
                $erros[] = "O banco de dados não conseguiu executar o pedido: " . $e->getMessage();                
            }
        }

        $this->carregarTemplate('/notas/verNota', $dados);
    }


    public function excluir() //exlcuir não possui uma tela propia, apenas pode ser acessado por "exibirNotas"
    {
        $id = $_POST['id'] ?? '';
        $erros = [];

        //Verifica id
        if(!filter_var($id , FILTER_VALIDATE_INT)) 
        {
            $_SESSION['success'] = "Este id não é válido (string,float...)-->edição id:". $id;
            header("Location: /notas/exibirNotas");
            exit();
        } else if(!(new Notes())->selectNote($id)) 
        {   
            $_SESSION['success'] = "Não foi possivel encontrar este id:" . $id. "-->edição";
            header("Location: /notas/exibirNotas");
            exit();
            
        } else 
        {   
            try
            {
            (new Notes())->deleteNote($id);
            $_SESSION['success'] = "Nota excluida com sucesso";
            header("Location: /notas/exibirNotas");
            exit();
            } catch (PDOException $e)
            {
                $_SESSION['success'] = "O banco de dados não conseguiu executar o pedido: " . $e->getMessage();
            }
        }
    
    }



}