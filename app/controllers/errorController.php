<?php


class errorController extends Controller
{

    public function errorDb() 
    {
        if(!isset($_SESSION['errorDb']))
        {
            header("Location: /user/login");
            exit();
        }
        $this->carregarTemplate('/errors/errorDb');  
    }

    public function errorUrl()
    {
        
        $this->carregarTemplate('/errors/errorUrl');
    }



}