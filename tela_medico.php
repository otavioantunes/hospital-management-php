<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Médicos</title>
</head>
<body>
    <p><h1>Médicos - Inclusão</h1></p>
    <?php
    //verifica se o formulario foi submetido
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        include('conexao.php');

        //prepara os dados para inserção
        $nome = $_POST["nome"];
        $cpf = $_POST["cpf"];
        $endereco = $_POST["endereco"];
        $numero = $_POST["numero"];
        $bairro = $_POST["bairro"];
        $cidade = $_POST["cidade"];
        $estado = $_POST["estado"];
        $crm = $_POST["crm"];
        $salario = $_POST["salario"];
        $celular = $_POST["celular"];
        $cod_esp = $_POST["cod_esp"];

        //prepara a consulta sql para inserção de dados
        $query = "INSERT INTO medico (nome, cpf, endereco, numero, bairro, cidade, estado, crm, salario, celular, cod_esp) VALUES ('$nome', '$cpf', '$endereco', '$numero', '$bairro', '$cidade','$estado','$crm','$salario','$celular','$cod_esp')";
        //executa a consulta SQL
        $resu = mysqli_query($con,$query);
        //verifica se conseguiu inserir o registro
        if(mysqli_insert_id($con)){
            echo"Inclusão realizada com sucesso!!!";
        }else{
            echo"ERRO ao inserir os dados:".mysqli_connect_error();
        }
        mysqli_close($con);
    }
    ?>
    <form method="post">
        <label>Nome:</label>
        <input type="text" size="80" maxlenght="100" name="nome" required><br><br>
        <label>CPF:</label>
        <input type="text" name="cpf" size="11" maxlenght="11" required><br><br>
        <label>Endereço:</label>
        <input type="text" size="80" maxlenght="100" name="endereco" required><br><br>
        <label>Número:</label>
        <input type="number" maxlenght="10" name="numero"><br><br>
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
        <label>CRM no.:</label>
            <input type="text" size="20" maxlenght="20" name="crm" required>
        <label>Salário:</label>
        <input type="number" min="0" max="30000" step="100" name="salario" required>
        <br><br>
        <label>Celular:</label>
        <input type="tel" name="celular" maxlenght="15" placeholder="(XX)XXXXX-XXXX">
        <br><br>
        <label>Especialidade:</label>
        <select name="cod_esp">
            <?php
            include("conexao.php");
            $query = 'SELECT * FROM especialidade ORDER BY descricao;';
            $resu = mysqli_query($con,$query) or die(mysqli_connect_error());
            while($reg = mysqli_fetch_array($resu)){

            ?>
            <option value="<?php echo $reg['id'];?>"> <?php echo $reg['descricao'];?></option>
            <?php
        }
        mysqli_close($con);
        ?>
        </select>
        <p><input type="submit" value="Enviar"></p>
            <input type="reset" value="Limpar">    
    </form>
</body>
</html>