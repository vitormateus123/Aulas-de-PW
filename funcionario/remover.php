<?php
    $id= $_REQUEST['id'];
    $sql="delete from funcionario where id=$id";

    include_once("../conexao.php");
        $result=mysqli_query($conexao,$sql) or die ("Erro no SQL");
        if($result)
        {
            header("location:listar.php");
        }