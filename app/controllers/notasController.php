<?php 
class notasController extends Controller {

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


    public function exibirNotas() //relatorio de todas as notas
    {   
        $dados = [] ;
        try 
        {
           $d = new Notes();
           $dados=$d->selectAllNotes();
        } catch (PDOException $e) 
        {
            echo "O banco de dados não conseguiu executar o pedido : " . $e->getMessage();
        } 

        $this->carregarTemplate('notas/exibirNotas',['dados'=> $dados]); //como o extract só desempacota o primeiro nivel do array, podemos colocar dados (array) dentro de outro array, assim nas views $dados continua sendo um array completo
    }



}