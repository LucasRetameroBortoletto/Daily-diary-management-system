<?php 
//automatizando o carregamento das classes, evitando que seja necessário utilizar a palavra require repetidamente toda vez que uma nova classe for instanciada em diferentes partes do sistema
spl_autoload_register(function($nome_arquivo) //captura a chamada de uma nova instancia
{
    if(file_exists('app/controllers/'.$nome_arquivo.'.php'))
    {
        require 'app/controllers/'.$nome_arquivo.'.php';

    } else if (file_exists('core/'.$nome_arquivo.'.php'))
    {
        require 'core/'.$nome_arquivo.'.php';

    } elseif(file_exists('app/models/'.$nome_arquivo.'.php'))
    {
        require 'app/models/'.$nome_arquivo.'.php';
    }
});