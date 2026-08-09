<?php

    session_start();
    include_once("conexao.php");
    $id_medico = filter_input(INPUT_GET, "id_medico", FILTER_SANITIZE_NUMBER_INT);
    $query = "SELECT * FROM medico WHERE id_medico = '$id_medico'";
    $result = mysqli_query($con, $query);
    $row = mysqli_fetch_assoc($result);
    $cod_esp = $row["cod_esp"];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD - Editar Médico</title>
</head>
<body>
    <h1>Alteração - Médico</h1>
    <?php
        if (isset($_SESSION['msg'])) {
            echo $_SESSION['msg'];
            unset($_SESSION['msg']);
        }
    ?>
    <form method="POST" action="proc_edit_medico.php">
        <input type="hidden" name="id_medico" value="<?php echo $row['id_medico']; ?>">

        <p>
            <label>Nome: </label>
            <input type="text" name="nome" size="100" value="<?php echo $row['nome']; ?>">
            <label>CPF: </label>
            <input type="text" name="cpf" size="30" value="<?php echo $row['cpf']; ?>">

            <fieldset>
                <legend>Endereço</legend>
                <table>
                    <tr>
                        <td>Endereço: </td>
                        <td>
                            <input type="text" name="endereco" value="<?php echo $row['endereco']; ?>">
                        </td>
                        <td>Numero: </td>
                        <td>
                            <input type="number" name="numero" value="<?php echo $row['numero']; ?>">
                        </td>
                    </tr>
                    <tr>
                        <td>Bairro: </td>
                        <td>
                            <input type="text" name="bairro" value="<?php echo $row['bairro']; ?>">
                        </td>
                    </tr>
                    <tr>
                        <td>Cidade: </td>
                        <td>
                            <input type="text" name="cidade" value="<?php echo $row['cidade']; ?>">
                        </td>
                        <td>Estado: </td>
                        <td>
                            <select name="estado">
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
        <label>CRM: </label>
        <input type="text" name="crm" value="<?php echo $row['crm']; ?>">
        <label>Salário: </label>
        <input type="text" name="salario" value="<?php echo $row['salario']; ?>">
        <label>Celular: </label>
        <input type="tel" name="celular" value="<?php echo $row['celular']; ?>">
        <p>
            <label>Especialidade: </label>
            <select name="cod_esp">
                <?php
                    $query = "SELECT * FROM especialidade;";
                    $resu = mysqli_query($con, $query) or die(mysqli_connect_error());
                    while ($reg = mysqli_fetch_assoc($resu)) {
                        if($reg['id'] === $cod_esp) {
                ?>
                            <option value="<?php echo $cod_esp; ?>" selected><?php echo $reg["descricao"]; ?></option>
                <?php }else { ?>
                            <option value="<?php echo $reg['id']; ?>"><?php echo $reg["descricao"]; ?></option>
                <?php       }
                    }
                    mysqli_close($con);
                ?>
            </select>
            <p><input type="submit" value="Salvar"></p>
        </p>
    </form>
</body>
</html>