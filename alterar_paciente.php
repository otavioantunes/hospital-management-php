<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edição de Paciente</title>
</head>
<body>
    <h1>Edição de Paciente</h1>
    <?php
        if($_SERVER["REQUEST_METHOD"] == "POST") {
            if (isset($_POST["atualizar"])) {
                include("conexao.php");

                $id = $_POST["id"];
                $nome = $_POST["nome"];
                $endereco = $_POST["endereco"];
                $numero = $_POST["numero"];
                $complemento = $_POST["complemento"];
                $bairro = $_POST["bairro"];
                $cidade = $_POST["cidade"];
                $estado = $_POST["estado"];
                $cpf = $_POST["cpf"];
                $rg = $_POST["rg"];
                $telefone = $_POST["telefone"];
                $celular = $_POST["celular"];
                $email = $_POST["email"];

                $query = "
                        UPDATE paciente SET nome='$nome', endereco='$endereco', numero='$numero',
                        complemento='$complemento', bairro='$bairro', cidade='$cidade', estado='$estado',
                        cpf='$cpf', rg='$rg', telefone='$telefone', celular='$celular', email='$email'
                         WHERE id='$id'";
                
                $resu = mysqli_query($con, $query);
                if ($resu) {
                    echo "Atualização realizada com sucesso!";
                }else {
                    echo "ERRO ao atualizar os dados: " . mysqli_error($con); 
                }
                mysqli_close($con);
                header("Location: consulta_paciente.php");

            }
            if ($_POST["cancelar"]) {
                header("Location: consulta_paciente.php");
            }
        }
    ?>

    <?php
        if ($_SERVER["REQUEST_METHOD"] == "GET") {
            if (isset($_GET["id"])) {
                include("conexao.php");

                $id = $_GET["id"];
                $query = "SELECT * FROM paciente WHERE id = $id";
                $resu = mysqli_query($con, $query);
                $row = mysqli_fetch_array($resu);



    ?>

    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $row["id"];?>"><br>
        <label>Nome: </label>
        <input type="text" name="nome" value="<?php echo $row["nome"];?>"><br>
        <label>Endereço: </label>
        <input type="text" name="endereco" value="<?php echo $row["endereco"];?>"><br>
        <label>Numero: </label>
        <input type="text" name="numero" value="<?php echo $row["numero"];?>"><br>
        <label>Complemento: </label>
        <input type="text" name="complemento" value="<?php echo $row["complemento"];?>"><br>
        <label>Bairro: </label>
        <input type="text" name="bairro" value="<?php echo $row["bairro"];?>"><br>
        <label>Cidade: </label>
        <input type="text" name="cidade" value="<?php echo $row["cidade"];?>"><br>
        <label>Estado:</label>
        <select name="estado">
            <option value="SP">São Paulo</option>
            <option value="MG">Minas Gerais</option>
            <option value="PR">Paraná</option>
            <option value="RJ">Rio de janeiro</option>
        </select>
        <br>
        <label>Cpf:</label>
        <input type="text" name="cpf" value="<?php echo $row["cpf"];?>"><br>
        <label>Rg:</label>
        <input type="text" name="rg" value="<?php echo $row["rg"];?>"><br>
        <label>Telefone:</label>
        <input type="text" name="telefone" value="<?php echo $row["telefone"];?>"><br>
        <label>Celular: </label>
        <input type="text" name="celular" value="<?php echo $row["celular"];?>"><br>
        <label>Email: </label>
        <input type="text" name="email" value="<?php echo $row["email"];?>"><br>
        <input type="submit" name="atualizar" value="Atualizar">
        <input type="submit" name="cancelar" value="Cancelar">
    </form>

    <?php
            }
        }
    ?>
</body>
</html>