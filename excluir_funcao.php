<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Funcionalidades Enfermagem</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

</head>
<body>
    <?php include("view/nav.php"); ?>

    <?php
        if(isset($_GET["id"])) {
            include("conexao.php");
            
            $id = $_GET["id"];
            $query = "SELECT * FROM funcao WHERE id = $id";
            $result = mysqli_query($con, $query);
            $row = mysqli_fetch_assoc($result);

            if ($row) {
                echo "<div style='background: #ededed;' class='container jumbotron mt-4 pb-4'>";
                echo "  <h1 class='lead display-4'> Exclusão </h1>";
                echo "  <hr>";
                echo "  <p class='mt-5'><b>ID:</b> " . $row["id"] . "</p>";
                echo "  <p><b>Descrição:</b> " . $row["descricao"] . "</p>";
                echo "  <hr class='mt-5'>";
                echo "  <p><b>Confirma a exclusão?</b></p>";
                echo "  <form method='POST' class='form-group'>";
                echo "      <input type='hidden' name='id' value='" . $row["id"] . "'>";
                echo "      <input class='btn btn-success' type='submit' name='confirmar' value='Sim'>";
                echo "      <input class='btn btn-warning' type='submit' name='cancelar' value='Não'>";
                echo "  </form>";
                echo "</div>";
            }else {
                echo "Especialidade não encontrada";
            }

            mysqli_close($con);
        }else {
            echo "ID da especialidade não especificado.";
        }
    ?>
    <?php

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            if(isset($_POST["confirmar"])) {
                include("conexao.php");

                $id = $_POST["id"];
                $query = "DELETE FROM funcao WHERE id = $id";
                $result = mysqli_query($con, $query);

                if ($result) {
                    echo "Função excluida com sucesso!";
                }else {
                    echo "ERRO ao excluir a função: " . mysqli_error($con);
                }
                
                mysqli_close($con);
            header("Location: consulta_funcao.php");
        }else {
            header("Location: consulta_funcao.php");
            exit;
        }
    }

    ?>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</html>
