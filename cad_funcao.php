'<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Funções da Enfermagem</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
    <?php include("view/nav.php"); ?>
    
    <div class="container">

        <h1 class="mt-5">Inclusão</h1>
        <hr>
        <form class="form-group" method="post" action="<?php $_SERVER["PHP_SELF"]; ?>">
            <label for="descricao p-4">Descrição:</label>
            <input class="form-control mt-4" type="text" name="descricao" id="descricao" size="100" maxlength="100" required>
            <input class="btn btn-success mt-4" type="submit" value="Enviar">
            <input class="btn btn-danger mt-4" type="reset" value="Limpar">
        </form>
    </div>


    <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                include('conexao.php');

                $descricao = $_POST["descricao"];

                $query = "INSERT INTO funcao (descricao) VALUES ('$descricao')";

                $resu = mysqli_query($con, $query);

                if (mysqli_insert_id($con)) {
                    echo "<p class='container alert alert-success mt-4'>Inclusâo realizada com sucesso!!</p>";
                }else {
                    echo "<p class='container alert alert-danger mt-4'>ERRO ao inserir os  dados : " . mysqli_connect_error() . "</p>";
                }

                mysqli_close($con);
            }
    ?>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</html>