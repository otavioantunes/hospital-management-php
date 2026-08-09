<?php

    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enfermeiros</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
    <?php
        include("view/nav.php");
        
        if (isset($_SESSION['msg'])) {
            echo $_SESSION['msg'];
            unset($_SESSION['msg']);
        }
    ?>
    <div class="container">
        <form method="POST">
            <p>
                    <h1>Enfermeiro</h1>
            </p>
                <table class="table table-striped">
                    <tr>
                        <th>matricula</th>
                        <th>nome</th>
                        <th> - </th>
                    </tr>
                    <?php
                        include("conexao.php");
                        $sql = "SELECT * FROM enfermeiro ORDER BY nome";
                        $resu = mysqli_query($con, $sql) or die(mysqli_connect_error());
                        while($reg = mysqli_fetch_array($resu)) {
                            echo "<tr><td class='align-middle'>" . $reg['matricula'] . "</td>";
                            echo "<td class='align-middle'>" . $reg['nome'] . "</td>";
                            echo "<td class='d-flex justify-content-end'><a class='btn btn-primary m-2' href='edit_enfermeiro.php?matricula=" . $reg['matricula'] . "'>Editar</a>";
                            echo "<a class='btn btn-warning m-2' href='del_enfermeiro.php?matricula=" . $reg['matricula'] . "'>Excluir</a></td>";
                        }
                    ?>
                </table>
            </p>
        </form>
    </div>
    
    <?php
        mysqli_close($con);
    ?>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</html>