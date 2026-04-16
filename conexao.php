<?php
    $servidor="localhost";
    $usuario="root";
    $senha="";
    $bd="crud";

    $conexao=mysqli_connect($servidor,$usuario,$senha,$bd);

    if (!$conexao)
    {
        die("Erro na conexão").mysqli_error($conexao);
    }

    mysqli_set_charset($conexao, "utf8mb4");


?>