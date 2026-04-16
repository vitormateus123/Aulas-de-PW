<?php
    include_once("../conexao.php");

    if ($_SERVER['REQUEST_METHOD'] == 'POST'){
        $nome = $_POST['nome'];
        $endereco = $_POST['endereco'];
        $cargo = $_POST['cargo'];
        $cpf = $_POST['cpf'];
        $salario = $_POST['salario'];
        $celular = $_POST['celular'];

        $sql = "insert into funcionario (nome,ender,cargo, cpf, salario,celular) values('$nome','$endereco','$cargo','$cpf','$salario','$celular')";

        $result=mysqli_query($conexao,$sql);

        if ($result) {
            echo "<script>
                    alert('Funcionário cadastrado com sucesso.');
                    window.location.href='listar.php';
                </script>";
        } else {
             echo "<script>
                    alert('Erro ao cadastrar');
                    window.location.href='listar.php';
                </script>";
            }
        }
?>