<?php
    include_once("../conexao.php");

    if ($_SERVER['REQUEST_METHOD'] == 'POST'){
        $id = $_POST['id'];
        $nome = $_POST['nome'];
        $endereco = $_POST['endereco'];
        $cargo = $_POST['cargo'];
        $cpf = $_POST['cpf'];
        $salario = $_POST['salario'];
        $celular = $_POST['celular'];

        $sql = "UPDATE funcionario 
        SET nome = '$nome', 
        ender = '$endereco', 
        cpf = '$cpf', 
        cargo = '$cargo', 
        salario = '$salario', 
        celular = '$celular' 
        WHERE id = $id";

        if(mysqli_query($conexao, $sql)) {
            echo "<script> 
                alert('Funcionário atualizado com sucesso!'); 
                window.location.href='listar.php';
                </script>";
        } else{
            echo "<script>
                alert('Erro ao atualizar'); 
                window.location.href='listar.php';
                </script>";
        }
    }
?>