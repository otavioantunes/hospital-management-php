<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Enfermeiros</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
    <?php include("view/nav.php"); ?>
    <div class="container">
            <p>
                <h1 class="mt-4">Enfermeiro - Inclusão</h1>
            </p>
            <hr>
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
            $rg = $_POST["rg"];
            $telefone = $_POST["telefone"];
            $celular = $_POST["celular"];
            $email = $_POST["email"];
            $salario = $_POST["salario"];
            $turno_trabalho = $_POST["turno_trabalho"];
            $id_funcao = $_POST["id_funcao"];


            // matricula integer AUTO_INCREMENT primary key,
            // nome varchar(100),
            // endereco varchar(100),
            // numero char(10),
            // bairro varchar(50),
            // cidade varchar(80),
            // estado char(2),
            // cpf varchar(11),
            // rg varchar(9),
            // telefone varchar(15),
            // celular varchar(15),
            // email varchar(100),
            // salario numeric(12, 2),
            // turno_trabalho varchar(15),
            // id_funcao integer references funcao (id)

            //prepara a consulta sql para inserção de dados
            $query = "
                    INSERT INTO enfermeiro (nome, endereco, numero, bairro, cidade, estado, cpf, rg, telefone, celular, email, salario, turno_trabalho, id_funcao)  
                    VALUES ('$nome', '$endereco', '$numero', '$bairro', '$cidade','$estado', '$cpf', '$rg', '$telefone', '$celular', '$email', '$salario','$turno_trabalho','$id_funcao')
                    ";
            //executa a consulta SQL
            $resu = mysqli_query($con,$query);
            //verifica se conseguiu inserir o registro
            if(mysqli_insert_id($con)){
                echo"<p class='alert alert-success'>Inclusão realizada com sucesso!!!</p>";
            }else{
                echo"<p class='alert alert-danger'>ERRO ao inserir os dados:" . mysqli_connect_error() . "</p>";
            }
            mysqli_close($con);
        }
        ?>
        <form method="post" class="form-group form-control">
            <label class="mt-3">Nome:</label>
            <input class="form-control" type="text" maxlenght="100" name="nome" required>
            <label class="mt-3">Endereço:</label>
            <input class="form-control" type="text" maxlenght="100" name="endereco" required>
            <label class="mt-3">Número:</label>
            <input class="form-control" type="number" maxlenght="10" name="numero" required>
            <label class="mt-3">Bairro:</label>
            <input class="form-control" type="text" maxlenght="60" name="bairro" required>
            <label class="mt-3">Cidade:</label>
            <input class="form-control" type="text" maxlenght="80" name="cidade" required>
            <label class="mt-3">Estado:</label>
                <select class="form-control" name="estado">
                    <option value="SP">São Paulo</option>
                    <option value="MG">Minas Gerais</option>
                    <option value="PR">Paraná</option>
                    <option value="RJ">Rio de janeiro</option>
                </select>
            <label class="mt-3">CPF:</label>
            <input class="form-control" type="text" name="cpf" maxlenght="11" required>
            <label class="mt-3">RG:</label>
            <input class="form-control" type="text" name="rg" maxlenght="9" required>
            <label class="mt-3">Telefone:</label>
            <input class="form-control" type="tel" name="telefone" maxlenght="15" placeholder="(XX)XXXXX-XXXX">
            <label class="mt-3">Celular:</label>
            <input class="form-control" type="tel" name="celular" maxlenght="15" placeholder="(XX)XXXXX-XXXX">
            <label class="mt-3">Email:</label>
            <input class="form-control" type="text" name="email" maxlenght="15" placeholder="example@emaill.com">
            <label class="mt-3">Salário:</label>
            <input class="form-control" type="number" min="0" max="30000" name="salario" required>
            <label class="mt-3">Turno de Trabalho:</label>
            <input class="form-control" type="text" name="turno_trabalho" maxlenght="15">
            <label class="mt-3">Função:</label>
            <select class="form-control" name="id_funcao">
                <?php
                    include("conexao.php");
                    $query = 'SELECT * FROM funcao ORDER BY descricao;';
                    $resu = mysqli_query($con, $query) or die(mysqli_connect_error());
                    while($reg = mysqli_fetch_array($resu)){

                ?>
                        <option value="<?php echo $reg['id'];?>"><?php echo $reg['descricao'];?></option>
                <?php
                    }
                    mysqli_close($con);
                ?>
            </select>
            <p class="mt-4">
                <input class="btn btn-success" type="submit" value="Enviar">
                <input class="btn btn-warning" type="reset" value="Limpar">
            </p>  
        </form>
    </div>
    
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</html>