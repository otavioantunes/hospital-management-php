<?php

    session_start();
    include_once("conexao.php");

    $id_medico = $_POST['id_medico'];
    $nome = $_POST['nome'];
    $cpf = $_POST['cpf'];
    $endereco = $_POST['endereco'];
    $numero = $_POST['numero'];
    $cidade = $_POST['cidade'];
    $estado = $_POST['estado'];
    $cod_esp = $_POST['cod_esp'];

    $bairro = $_POST["bairro"];
    $salario = $_POST["salario"];
    $crm = $_POST["crm"];
    $celular = $_POST["celular"];

    $query = "
        UPDATE medico SET nome = '$nome', cpf = '$cpf', endereco = '$endereco', numero = '$numero',
        cidade = '$cidade', estado = '$estado', cod_esp = '$cod_esp', bairro = '$bairro', 
        salario = '$salario', crm = '$crm', celular = '$celular' WHERE id_medico = '$id_medico';
    ";
    $result = mysqli_query($con, $query) or die(mysqli_connect_error());

    if (mysqli_affected_rows($con)) {
        $_SESSION["msg"] = "<p style='color: green;'>Médico alterado com sucesso</p>";
        header("Location: alter_medico.php");
    }else {
        $_SESSION["msg"] = "<p style='color: red;'>Médico não foi alterado, verifique</p>";
        header("Location: alter_medico.php");
    }

    mysqli_close($con);
?>