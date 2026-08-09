<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Especialidade Médica</title>
</head>
<body>
    
    <h1>Inclusão</h1>
    <form method="post" action="cad_especialidade.php">
        <label for="nome">Nome:</label>
        <input type="text" name="nome" id="nome" size="100" maxlength="100" required>
        <p>
            <label for="sigla">Sigla:</label>
            <input type="text" name="sigla" id="sigla" size="3" maxlength="3" required>
        </p>
            <input type="submit" value="Enviar">
            <input type="reset" value="Limpar">
    </form>

    <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                include('conexao.php');

                $nome = $_POST["nome"];
                $sigla = $_POST["sigla"];

                $query = "INSERT INTO especialidade (descricao, sigla) VALUES ('$nome', '$sigla')";

                $resu = mysqli_query($con, $query);

                if (mysqli_insert_id($con)) {
                    echo "Inclusâo realizada com sucesso!!";
                }else {
                    echo "ERRO ao inserir os dados : ".mysqli_connect_error();
                }

                mysqli_close($con);
            }
    ?>
</body>
</html>