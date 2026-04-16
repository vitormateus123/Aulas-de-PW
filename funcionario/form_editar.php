<?php
    include_once ("../menu.php");
    include_once("../conexao.php")
?>
<div class="container mt-5 d-flex justify-content-center">
    <div class="card shadow-lg p-4" style="max-width: 500px; width: 100%;">
        
        <h2 class="text-center mb-4">Atualizar Funcionário</h2>
        <?php
            $id = $_REQUEST['id'];// pega o ID que veio na URL
            $sql = "select * from funcionario where id = $id";  // localiza o funcionário
            $result = mysqli_query($conexao, $sql) or die("Erro no SQL"); // executa o sql
            $linha = mysqli_fetch_assoc($result); // associa os dados a uma linha
        ?>

        <form action="atualizar.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $linha['id']; ?>"> 
            <!-- input hidden é invisível, vamos usar para o ID -->

            <div class="mb-3">
                <label class="form-label">Nome</label>
                <input type="text" class="form-control" placeholder="Insira o nome" name="nome" value="<?php echo $linha['nome']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Endereço</label>
                <input type="text" class="form-control" placeholder="Insira o endereço" name="endereco" value="<?php echo $linha['ender']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Cargo</label>
                <input type="text" class="form-control" placeholder="Insira o cargo" name="cargo" value="<?php echo $linha['cargo']; ?>"required>
            </div>

            <div class="mb-3">
                <label class="form-label">CPF</label>
                <input type="text" class="form-control" placeholder="Insira o CPF" name="cpf" value="<?php echo $linha['cpf']; ?>"required>
            </div>

            <div class="mb-3">
                <label class="form-label">Salário</label>
                <input type="text" class="form-control" placeholder="Insira o salário" name="salario" value="<?php echo $linha['salario']; ?>"required>
            </div>

            <div class="mb-4">
                <label class="form-label">Celular</label>
                <input type="text" class="form-control" placeholder="Insira o celular" name="celular" value="<?php echo $linha['celular']; ?>" required>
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