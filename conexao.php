<?php

    $servidor = getenv('DB_HOST') ?: 'localhost';
    $usuario = getenv('DB_USER') ?: 'root';
    $senha = getenv('DB_PASS') ?: '';
    $db = getenv('DB_NAME') ?: 'clinica';

    $con = mysqli_connect($servidor, $usuario, $senha, $db);
    if (!$con) {
        print("Erro na conexão com MYSQL!");
        print("Erro: ".mysqli_connect_error());
        exit;
    }

    //result = recebe o resultado da funcao onde passamos a conexao do banco junto com a query;

?>