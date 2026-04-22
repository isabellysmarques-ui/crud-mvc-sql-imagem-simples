<?php

function conectar() {
    $con = msqli_connect("localhost", "root", "120607", "bd_loja_mvc", 3307);

    /*
Testar Conexão
 if (!$con) {
    die("Erro na conexão com o banco!");
  }
*/
   return $con;
}