<?php
// code of patient table




?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta Paciente</title>
</head>
<body>
    <center>
        <h1>Consulta de Pacientes</h1>
        <table border="3" width="90%">
            <tr>
                <th>id</th>
                <th>nome</th>
                <th>endereco</th>
                <th>telefone</th>
                <th>email</th>
                <th> - </th>
            </tr>
            <?php
                include("conexao.php");

                $query = "SELECT * FROM paciente";
                $resu = mysqli_query($con, $query);
                while ($reg = mysqli_fetch_array($resu)) {
                    echo  "<tr>";
                        echo "<td>". $reg['id'] . "</td>";
                        echo "<td>" . $reg['nome'] . "</td>";
                        echo "<td>" . $reg['endereco'] . "</td>";
                        echo "<td>" . $reg['telefone'] . "</td>";
                        echo "<td>" . $reg['email'] . "</td>";
                        echo "<td>
                            <form method='POST'>
                                <a href='alterar_paciente.php?id=" . $reg['id'] . "'>Editar</a>
                                <a href=''>Excluir</a>
                            </form>
                        </td>";
                    echo "</tr>";
                }
                mysqli_close($con);
            ?>
        </table>
    </center>
</body>
</html>