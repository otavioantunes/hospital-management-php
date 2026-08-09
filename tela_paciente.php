<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Pacientes</title>
</head>
<body>
    <p><h1>Pacientes - Inclusão</h1></p>
    <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            include("conexao.php");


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

            $query = "INSERT INTO paciente (nome, endereco, numero, complemento, bairro, cidade, estado, cpf, rg, telefone, celular, email) VALUES 
            ('$nome', '$endereco', '$numero', '$complemento', '$bairro', '$cidade', '$estado', '$cpf', '$rg', '$telefone', '$celular', '$email')";

            $resu = mysqli_query($con, $query);

            if(mysqli_insert_id($con)) {
                echo "inclusao realizada com sucesso";
            }else {
                echo "erro ao inserir o dado";
            }

            mysqli_close($con);
        }
    ?>

    <form method="post">
        <label>Nome:</label>
        <input type="text" size="80" maxlenght="100" name="nome" required><br><br>
        <label>Endereço:</label>
        <input type="text" size="80" maxlenght="100" name="endereco" required><br><br>
        <label>Número:</label>
        <input type="number" maxlenght="10" name="numero"><br><br>
        <label>Complemento:</label>
        <input type="text" name="complemento" size="11" maxlenght="30" required><br><br>
        <label>Bairro:</label>
        <input type="text" size="60" maxlenght="60" name="bairro" required><br><br>
        <label>Cidade:</label>
        <input type="text" size="40" maxlenght="80" name="cidade" required><br><br>
        <label>Estado:</label>
            <select name="estado">
                <option value="SP">São Paulo</option>
                <option value="MG">Minas Gerais</option>
                <option value="PR">Paraná</option>
                <option value="RJ">Rio de janeiro</option>
            </select>
            <br><br>
        <label>CPF:</label>
        <input type="text" name="cpf" size="11" maxlenght="11" required><br><br>
        <label>RG:</label>
        <input type="text" name="rg" size="11" maxlenght="9" required><br><br>
        <label>Telefone:</label>
        <input type="tel" name="telefone" maxlenght="15" placeholder="(XX)XXXXX-XXXX"><br><br>
        <label>Celular:</label>
        <input type="text" name="celular" maxlenght="15" placeholder="(XX)XXXXX-XXXX"><br><br>
        <label>Email:</label>
        <input type="text" name="email" maxlenght="15" placeholder="aaaaa@emaill.com"><br><br>
        </select>
        <p><input type="submit" value="Enviar"></p>
            <input type="reset" value="Limpar">    
    </form>
</body>
</html>