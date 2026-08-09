<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Especialidades Médicas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

</head>
<body>
    <?php include("view/nav.php"); ?>

    <div class="container">
        <h1 class="mt-4">Alteração de Função</h1>
        <?php

            if (isset($_GET["id"])) {
                include("conexao.php");

                $id = $_GET["id"];
                $query = "SELECT * FROM funcao WHERE id=$id";
                $result = mysqli_query($con, $query);
                $row = mysqli_fetch_array($result);
            //}

        ?>

        <form class="mt-4 form-group" method="POST" action="<?php $_SERVER['PHP_SELF']; ?>">
            <input type="hidden" name="id" value="<?php echo $row["id"]; ?>">
            <label>Descrição da Função:</label>
            <input class="form-control mt-2 mb-4" type="text" name="descricao" size="100" required value="<?php echo $row["descricao"]; ?>">
            <input class="btn btn-success" type="submit" name="atualizar" value="Atualizar">
            <input class="btn btn-warning" type="submit" name="cancelar" value="Cancelar">

        </form>

        <?php
            }
        ?>
    </div>
    
    <?php

        if ($_SERVER["REQUEST_METHOD"]) {

            if(isset($_POST["atualizar"])) {
                include("conexao.php");

                $id = $_POST["id"];
                $descricao = $_POST["descricao"];

                $query = "UPDATE funcao SET descricao='$descricao' WHERE id=$id";
            
                $resu = mysqli_query($con, $query);

                if($resu) {
                    echo "Atualização realizada com sucesso!";
                }else {
                    echo "ERRO ao atualizar os dados: " . mysqli_error($con);
                }

                mysqli_close($con);
                header("Location: consulta_funcao.php");
            }

            if(isset($_POST["cancelar"])) {
                header("Location: consulta_funcao.php");
            }

        }


    ?>
    
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</html>