<?php

    session_start();
    include_once("conexao.php");
    $id_medico = filter_input(INPUT_GET, "id_medico", FILTER_SANITIZE_NUMBER_INT);
    $query = "
            SELECT * FROM medico m INNER JOIN especialidade e ON m.cod_esp = e.id 
            WHERE id_medico = '$id_medico'
            ";
    $result = mysqli_query($con, $query);
    $row = mysqli_fetch_assoc($result);
    $especialidade = $row["descricao"];

?>

<?php
    if($_SERVER['REQUEST_METHOD'] == "POST") {
        if (isset($_POST["excluir"])) {
            $query = "DELETE FROM medico WHERE id_medico = '$id_medico'";
            $result = mysqli_query($con, $query);
            if ($result) {
                $_SESSION["msg"] = "<p style='color: green;'>médico excluído com sucesso</p>";
            }else {
                $_SESSION["msg"] = "<p style='color: red;'>erro, o perfil não foi excluído</p>";
            }
            header("Location: alter_medico.php");
        }else {
            $_SESSION["msg"] = "<p style='color: blue;'>Exclusão cancelada</p>";
        }
        header("Location: alter_medico.php");
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Excluir Médico</title>
</head>
<body>
    <h1>Excluir Medico</h1>
    <p>Nome: <?php echo $row["nome"]; ?></p>
    <p>CPF: <?php echo $row["cpf"]; ?></p>
    <p>CRM: <?php echo $row["crm"]; ?></p>
    <p>Salário: <?php echo $row["salario"]; ?></p>
    <p>Especialidade: <?php echo $row["descricao"]; ?></p>
    
    <form action="<?php $_SERVER['PHP_SELF']; ?>" method="POST">
        <input type="submit" name="excluir" value="sim">
        <input type="submit" name="cancelar" value="nao">
    </form>
</body>
</html>