<?php 
Class homeController extends Controller
{
    public function index() //pagina e classe padrao, são estas obrigatorias de acordo com as regras definidas pelo core.php 
    {
        //1 chamar um model (buscar data database) <--> não é obrigatorio
        //2 chamar uma view
        //3 fazer a junção de backend e frontend(utilizando o template)


        $this->carregarTemplate('home');
    }


}