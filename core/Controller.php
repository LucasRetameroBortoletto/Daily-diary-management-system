<?php 

class Controller
{
        public $dados;

        public function __construct()
        {
            $this->dados = array();
        }
        
        //juntando/buscando a parte visual e os chamados/dados do banco de dados
        public function carregarTemplate($nomeView, $dadosModel = array())
        {
            $this->dados = $dadosModel;
            require 'app/views/template.php';
        }
        
        //extraindo os dados de $dadoModel a função transforma dados associativos em respectivas variaveis com o mesmo valor;
        //['ano'] = 1996 passa a ser $ano = '1996'
        public function carregarViewNoTemplate($nomeView, $dadosModel = array())
        {
            extract($dadosModel);
            require 'app/views/'.$nomeView.'.php';
        }

}

