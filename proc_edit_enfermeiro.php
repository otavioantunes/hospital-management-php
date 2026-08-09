<?php

    session_start();
    include_once("conexao.php");

    // matricula integer AUTO_INCREMENT primary key,
    // nome varchar(100),
    // endereco varchar(100),
    // numero char(10),
    // bairro varchar(50),
    // cidade varchar(80),
    // estado char(2),
    // cpf varchar(11),
    // rg varchar(9),
    // telefone varchar(15),
    // celular varchar(15),
    // email varchar(100),
    // salario numeric(12, 2),
    // turno_trabalho varchar(15),
    // id_funcao integer references funcao (id)

    $matricula = $_POST['matricula'];
    $nome = $_POST['nome'];
    $endereco = $_POST['endereco'];
    $numero = $_POST['numero'];
    $bairro = $_POST["bairro"];
    $cidade = $_POST['cidade'];
    $estado = $_POST['estado'];
    $cpf = $_POST['cpf'];
    $rg = $_POST['rg'];
    $telefone = $_POST["telefone"];
    $celular = $_POST["celular"];
    $salario = $_POST["salario"];
    $email = $_POST["email"];
    $turno_trabalho = $_POST["turno_trabalho"];
    $id_funcao = $_POST['id_funcao'];
    

    $query = "
        UPDATE enfermeiro SET nome = '$nome', endereco = '$endereco', numero = '$numero', bairro = '$bairro',
        cidade = '$cidade', estado = '$estado', cpf = '$cpf', rg = '$rg', id_funcao = '$id_funcao', telefone = '$telefone',
        celular = '$celular', salario = '$salario', email = '$email', turno_trabalho = '$turno_trabalho', id_funcao = '$id_funcao' 
        WHERE matricula = '$matricula';
    ";
    $result = mysqli_query($con, $query) or die(mysqli_connect_error());

    if (mysqli_affected_rows($con)) {
        $_SESSION["msg"] = "<div class='container alert alert-success mt-4'>Enfermeiro alterado com sucesso</div>";
        header("Location: alterar_enfermeiro.php");
    }else {
        $_SESSION["msg"] = "<div class='container alert alert-danger mt-4'>Enfermeiro não foi alterado, verifique</div>";
        header("Location: alterar_enfermeiro.php");
    }

    mysqli_close($con);
?>