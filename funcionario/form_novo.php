<?php
    include_once ("../menu.php");
?>
<div class="container mt-5 d-flex justify-content-center">
    <div class="card shadow-lg p-4" style="max-width: 500px; width: 100%;">
        
        <h2 class="text-center mb-4">Cadastrar Funcionário</h2>

        <form action="inserir.php" method="POST">

            <div class="mb-3">
                <label class="form-label">Nome</label>
                <input type="text" class="form-control" placeholder="Insira o nome" name="nome" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Endereço</label>
                <input type="text" class="form-control" placeholder="Insira o endereço" name="endereco" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Cargo</label>
                <input type="text" class="form-control" placeholder="Insira o cargo" name="cargo" required>
            </div>

            <div class="mb-3">
                <label class="form-label">CPF</label>
                <input type="text" class="form-control" placeholder="Insira o CPF" name="cpf" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Salário</label>
                <input type="text" class="form-control" placeholder="Insira o salário" name="salario" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Celular</label>
                <input type="text" class="form-control" placeholder="Insira o celular" name="celular" required>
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