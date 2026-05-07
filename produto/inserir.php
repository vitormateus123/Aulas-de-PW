<?php
    include_once("../conexao.php");

    if ($_SERVER['REQUEST_METHOD'] == 'POST'){
        $descricao = $_POST['descricao'];
        $qtd = $_POST['qtd'];
        $preco = $_POST['preco'];

        $sql = "insert into produto (descricao,qtd,preco) values('$descricao','$qtd','$preco')";

        $result=mysqli_query($conexao,$sql);

        if ($result) {
            echo "<script>
                    alert('Produto cadastrado com sucesso.');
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