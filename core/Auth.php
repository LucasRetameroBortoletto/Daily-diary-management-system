<?php

//Este arquivo tem a função de verificar se o osuario esta autenticado, e portanto, se tem permissão para navegar entre o projeto


class Auth 
{
    public static function verifyUser($controller,$metodo): bool
    {
        $public = [
            "errorController" => ["errorDb", "errorUrl"],
            "userController" => ["login", "cadastraUser","logout"]
        ];

        if(!isset($_SESSION['user_info']))
        {
            if(isset($public[$controller]))
            {
                if(in_array($metodo, $public[$controller], true))
                {
                    return true;
                } else
                {
                    return false;
                }
            } else
            {
                return false;
            }
        }else
        {
            return true;
        }

       
    }



}