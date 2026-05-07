<?php
    include_once("../conexao.php");

    if ($_SERVER['REQUEST_METHOD'] == 'POST'){
        $id = $_POST['id'];
        $descricao = $_POST['descricao'];
        $qtd = $_POST['qtd'];
        $preco = $_POST['preco'];

        $sql = "UPDATE produto 
        SET descricao = '$descricao', 
        qtd = '$qtd', 
        preco = '$preco' 
        WHERE id = $id";

        if(mysqli_query($conexao, $sql)) {
            echo "<script> 
                alert('Produto atualizado com sucesso!'); 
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