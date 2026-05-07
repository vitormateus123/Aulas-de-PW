<?php
    include_once ("../menu.php");
    include_once("../conexao.php")
?>
<div class="container mt-5 d-flex justify-content-center">
    <div class="card shadow-lg p-4" style="max-width: 500px; width: 100%;">
        
        <h2 class="text-center mb-4">Atualizar Produto</h2>
        <?php
            $id = $_REQUEST['id'];// pega o ID que veio na URL
            $sql = "select * from produto where id = $id";  // localiza o funcionário
            $result = mysqli_query($conexao, $sql) or die("Erro no SQL"); // executa o sql
            $linha = mysqli_fetch_assoc($result); // associa os dados a uma linha
        ?>

        <form action="atualizar.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $linha['id']; ?>"> 
            <!-- input hidden é invisível, vamos usar para o ID -->

            <div class="mb-3">
                <label class="form-label">Descrição</label>
                <input type="text" class="form-control" placeholder="Insira o produto" name="descricao" value="<?php echo $linha['descricao']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Quantidade</label>
                <input type="text" class="form-control" placeholder="Insira a quantidade" name="qtd" value="<?php echo $linha['qtd']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Preço</label>
                <input type="text" class="form-control" placeholder="Insira o preço" name="preco"  value="<?php echo $linha['preco']; ?>" required>
            </div>

            <div class="d-flex justify-content-between">
                <input class="btn btn-success w-50 me-2" type="submit" value="Editar">
                <input class="btn btn-outline-secondary w-50 ms-2" type="reset" value="Cancelar">
            </div>


        </form>
    </div>
</div>
</body>
</html>