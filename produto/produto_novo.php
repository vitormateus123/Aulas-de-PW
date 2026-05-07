<?php
    include_once ("../menu.php");
?>
<div class="container mt-5 d-flex justify-content-center">
    <div class="card shadow-lg p-4" style="max-width: 500px; width: 100%;">
        
        <h2 class="text-center mb-4">Cadastrar Produto</h2>

        <form action="inserir.php" method="POST">

            <div class="mb-3">
                <label class="form-label">Descrição</label>
                <input type="text" class="form-control" placeholder="Insira o produto" name="descricao" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Quantidade</label>
                <input type="text" class="form-control" placeholder="Insira a quantidade" name="qtd" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Preço</label>
                <input type="text" class="form-control" placeholder="Insira o preço" name="preco" required>
            </div>

            <div class="d-flex justify-content-between">
                <input class="btn btn-success w-50 me-2" type="submit" value="Cadastrar">
                <input class="btn btn-outline-secondary w-50 ms-2" type="reset" value="Cancelar">
            </div>

        </form>
    </div>
</div>
</body>
</html>