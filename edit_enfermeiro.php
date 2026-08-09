<?php

    session_start();
    include_once("conexao.php");
    $matricula = filter_input(INPUT_GET, "matricula", FILTER_SANITIZE_NUMBER_INT);
    $query = "SELECT * FROM enfermeiro WHERE matricula = '$matricula'";
    $result = mysqli_query($con, $query);
    $row = mysqli_fetch_assoc($result);
    $id_funcao = $row["id_funcao"];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD - Editar Enfermeiro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

</head>
<body>
    <?php include("view/nav.php"); ?>
    <div class="container">
        <?php
            if (isset($_SESSION['msg'])) {
                echo $_SESSION['msg'];
                unset($_SESSION['msg']);
            }
        ?>
    <h1 class="mt-4">Alteração - Enfermeiro</h1>
    <hr>

    <form class="form-group mt-4" method="POST" action="proc_edit_enfermeiro.php">
        <input type="hidden" name="matricula" value="<?php echo $row['matricula']; ?>">

        <p>
            <label>Nome: </label>
            <input class="form-control mt-2 mb-3" type="text" name="nome" size="100" value="<?php echo $row['nome']; ?>">

            <fieldset>
                <legend>Endereço</legend>
                <table class="table">
                    <tr>
                        <td>Endereço: </td>
                            <td>
                                <input class="form-control" type="text" name="endereco" value="<?php echo $row['endereco']; ?>">
                            </td>
                        </td>
                        <td>Numero: </td>
                        <td>
                            <input class="form-control" type="number" name="numero" value="<?php echo $row['numero']; ?>">
                        </td>
                    </tr>
                    <tr>
                        <td>Bairro: </td>
                        <td colspan="3">
                            <input class="form-control" type="text" name="bairro" value="<?php echo $row['bairro']; ?>">
                        </td>
                    </tr>
                    <tr>
                        <td>Cidade: </td>
                        <td>
                            <input class="form-control" type="text" name="cidade" value="<?php echo $row['cidade']; ?>">
                        </td>
                        <td>Estado: </td>
                        <td>
                            <select class="form-control" name="estado">
                                <option value="<?php echo $row['estado']; ?>" selected><?php echo $row['estado']; ?></option>
                                <option value="SP">SP</option>
                                <option value="BA">BA</option>
                                <option value="RJ">RJ</option>
                                <option value="MG">MG</option>
                                <option value="PR">PR</option>
                            </select>
                        </td>
                    </tr>
                    </table>
                </fieldset>
        </p>
        <label>CPF: </label>
        <input class="form-control mt-2 mb-3" type="text" name="cpf" size="30" value="<?php echo $row['cpf']; ?>">
        <label>RG: </label>
        <input class="form-control mt-2 mb-3" type="text" name="rg" size="30" value="<?php echo $row['rg']; ?>">
        <label>telefone: </label>
        <input class="form-control mt-2 mb-3" type="tel" name="telefone" value="<?php echo $row['telefone']; ?>">
        <label>Celular: </label>
        <input class="form-control mt-2 mb-3" type="tel" name="celular" value="<?php echo $row['celular']; ?>">
        <label>Email:</label>
        <input class="form-control mt-2 mb-3" type="text" name="email" maxlenght="15" placeholder="example@emaill.com" value="<?php echo $row['email']; ?>"><br><br>
        <label>Salário: </label>
        <input class="form-control mt-2 mb-3" type="text" name="salario" value="<?php echo $row['salario']; ?>">
        <label>Turno de Trabalho: </label>
        <input class="form-control mt-2 mb-3" type="text" name="turno_trabalho" value="<?php echo $row['turno_trabalho']; ?>">
        <p>
            <label>Função: </label>
            <select class="form-control mt-2 mb-3" name="id_funcao">
                <?php
                    $query = "SELECT * FROM funcao;";
                    $resu = mysqli_query($con, $query) or die(mysqli_connect_error());
                    while ($reg = mysqli_fetch_assoc($resu)) {
                        if($reg['id'] === $id_funcao) {
                ?>
                            <option value="<?php echo $id_funcao; ?>" selected><?php echo $reg["descricao"]; ?></option>
                <?php }else { ?>
                            <option value="<?php echo $reg['id']; ?>"><?php echo $reg["descricao"]; ?></option>
                <?php       }
                    }
                    mysqli_close($con);
                ?>
            </select>
            <p class="mt-5">
                <input class="btn btn-success" type="submit" value="Salvar">
                <a class="btn btn-warning" href="alterar_enfermeiro.php">Cancelar</a>
            </p>
        </p>
    </div>

    </form>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</html>