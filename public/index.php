<?php 
session_start();

require_once __DIR__ . '/../autoload.php'; //O autload é ativado sempre que algo é instanciado, ou quando o php nao sabe onde esta aquela classe no codigo, neste caso como COre foi instanciado o propio autoload chama o arquivo correspondente

$c = new Core();