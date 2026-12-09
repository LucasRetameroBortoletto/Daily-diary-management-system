<?php 
session_start();

require 'autoload.php'; //O autload é ativado sempre que algo é instanciado no codigo, neste caso como COre foi instanciado o propio autoload chama o arquivo correspondente

$c = new Core();