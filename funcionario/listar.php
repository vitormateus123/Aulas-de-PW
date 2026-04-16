<?php
    include "../menu.php";
    include "../conexao.php";

    $sql = "Select * from funcionario";
    $result=mysqli_query($conexao,$sql) or die ("Erro no SQL");
?>

<div class="container mt-5">
    <div class="card shadow-lg border-0">
        
        <div class="card-header bg-secondary text-white text-center">
            <h4 class="mb-0">Listagem de Funcionários</h4>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Nome</th>
                            <th>Salário</th>
                            <th>Cargo</th>
                            <th>Telefone</th>
                            <th class="text-center">Operações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            while ($linha=mysqli_fetch_assoc($result))
                            {
                                $idModal = "modalRemover".$linha['id']; // ID único
                        ?>
                            <tr>
                                <td class="fw-semibold"><?php echo $linha['nome']; ?></td>
                                <td class="text-success fw-bold">R$ <?php echo $linha['salario']; ?></td>
                                <td>
                                    <span class="badge bg-secondary">
                                        <?php echo $linha['cargo']; ?>
                                    </span>
                                </td>
                                <td><?php echo $linha['celular']; ?></td>

                                <td class="text-center">
                                    <a href="form_editar.php?id=<?php echo $linha['id']; ?>" 
                                       class="btn btn-outline-success btn-sm me-1">
                                        ✏️
                                    </a>

                                    <button type="button" 
                                            class="btn btn-outline-danger btn-sm"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#<?php echo $idModal; ?>">
                                        🗑️
                                    </button>

                                    <!-- Modal -->
                                    <div class="modal fade" id="<?php echo $idModal; ?>" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">

                                                <div class="modal-header bg-danger text-white">
                                                    <h5 class="modal-title">Confirmar Remoção</h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                </div>

                                                <div class="modal-body text-center">
                                                    <p class="mb-0">
                                                        Deseja remover <strong><?php echo $linha['nome']; ?></strong>?
                                                    </p>
                                                </div>

                                                <div class="modal-footer justify-content-center">
                                                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                                                        Cancelar
                                                    </button>

                                                    <a href="remover.php?id=<?php echo $linha['id']; ?>" 
                                                       class="btn btn-danger btn-sm">
                                                        Sim, remover
                                                    </a>
                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                </td>
                            </tr>
                        <?php
                            }
                        ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

</body>
</html>