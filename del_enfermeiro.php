<?php

    session_start();
    include_once("conexao.php");
    $matricula = filter_input(INPUT_GET, "matricula", FILTER_SANITIZE_NUMBER_INT);
    $query = "
            SELECT * FROM enfermeiro e INNER JOIN funcao f ON e.id_funcao = f.id 
            WHERE matricula = '$matricula'
            ";
    $result = mysqli_query($con, $query);
    $row = mysqli_fetch_assoc($result);
    $funcao = $row["descricao"];

?>

<?php
    if($_SERVER['REQUEST_METHOD'] == "POST") {
        if (isset($_POST["excluir"])) {
            $query = "DELETE FROM enfermeiro WHERE matricula = '$matricula'";
            $result = mysqli_query($con, $query);
            if ($result) {
                $_SESSION["msg"] = "<div class='container alert alert-success mt-4'>enfermeiro excluído com sucesso</div>";
            }else {
                $_SESSION["msg"] = "<div class='container alert alert-danger mt-4'>erro, o perfil não foi excluído</div>";
            }
            header("Location: alterar_enfermeiro.php");
        }else {
            $_SESSION["msg"] = "<div class='container alert alert-primary mt-4'>Exclusão cancelada</div>";
        }
        header("Location: alterar_enfermeiro.php");
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Excluir Médico</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

</head>
<body>
    <?php include("view/nav.php"); ?>

    <div style='background: #ededed;' class='container jumbotron mt-4 pb-4'">
        <h1 class="display-4 lead">Excluir Enfermeiro</h1>
        <hr>
        <p class='mt-5'><b>Nome:</b> <?php echo $row["nome"]; ?></p>
        <p><b>CPF: </b><?php echo $row["cpf"]; ?></p>
        <p><b>Email: </b> <?php echo $row["email"]; ?></p>
        <p><b>Salário: </b> <?php echo $row["salario"]; ?></p>
        <p><b>Turno de Trabalho: </b> <?php echo $row["turno_trabalho"]; ?></p>
        <p><b>Especialidade: </b> <?php echo $row["descricao"]; ?></p>

        <hr class='mt-5'>
        <p><b>Confirma a exclusão?</b></p>
        <form action="<?php $_SERVER['PHP_SELF']; ?>" method="POST">
            <input class="btn btn-success" type="submit" name="excluir" value="sim">
            <input class="btn btn-danger" type="submit" name="cancelar" value="nao">
        </form>
    </div>

</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</html>