<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Função Enfermagem</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

</head>
<body>
    <?php include("view/nav.php"); ?>
    
    <form action="POST">
        <div class="container">
            <p>
                <h1 class="mt-4">Função Enfermagem</h1>
                <hr>
            </p>
            <table class="table table-striped mt-4">
                <?php

                    include("conexao.php");
                    $query = "SELECT * FROM funcao order by descricao";
                    $resu = mysqli_query($con, $query) or die(mysqli_connect_error());
                    echo "<tr><td><b> Descrição           </td><td></td></tr>";
                    while ($reg = mysqli_fetch_array($resu)) {
                        echo "<tr><td class='align-middle'>" . $reg["descricao"] . "</td>";
                        echo "<td class='d-flex justify-content-end'><a class='btn btn-primary m-1' href='alterar_funcao.php?id=" . $reg["id"] . "'>Editar</a>";
                        echo "<a class='btn btn-warning m-1' href='excluir_funcao.php?id=" . $reg["id"] . "'>Excluir</a></td></tr>";
                    }

                ?>
        </table>
        </div>

    </form>
    <?php
        mysqli_close($con);
    ?>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</html>