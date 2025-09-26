<?php

$host = 'localhost';
$user = 'root';
$db   = 'cadastro_clientes';
$p = '';

$dsn = "mysql:host=$host;dbname=$db;charset=utf8";

try{
    $pdo = new PDO($dsn, $user, $p);
 
} 

  catch (\PDOException $e){

    die("Erro" . $e->getMessage()); // verificação erro de conexão 

}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome   = $_POST["nome"];
    $idade  = $_POST["idade"];
    $email  = $_POST["email"];
    $data   = $_POST["data_cadastro"];

    $sql = "INSERT INTO clientes (nome, idade, email, data_cadastro) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);

    try {
        $stmt->execute([$nome, $idade, $email, $data]);
    } catch (PDOException $e) {
        die("Erro" . $e->getMessage()); // erro de cadastro
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulário Cliente</title>
</head>
<body>

    <style>
        body{
            padding: 20px;
            max-width: 120vw;
        }

        form{
            display: grid;
            gap: 20px;
            padding: 10px;
            margin-left: 46%;
            color: white;
        }

        input::placeholder{
            color: rgba(165, 160, 160, 0.466);
        }

        input{
            padding:7px;
        }

        button{
            padding: 7px;
            width: 120px;
            margin-top: 10px;
            margin-left: 40px;
        }
    </style>

    <form action="" method="post">

        <label for="nome">
            <input type="text" name="nome" placeholder="Nome do cliente" id="nome" required>
        </label>

        <label for="idade">
            <input type="number" name="idade" placeholder="Idade" id="idade" required>
        </label>

        <label for="email">
            <input type="text" name="email" placeholder="Email do cliente" id="email" required>
        </label>

        <label for="data_cadastro">
            <input type="datetime-local" name="data_cadastro" id="data_cadastro" required>
        </label>

        <button type="submit">Cadastrar</button>
    </form>

    <div id="res"></div>

    <script>
        const inputNome = document.getElementById('nome');
        const resposta  = document.getElementById('res');

        inputNome.addEventListener('input', () => {
            const nome = inputNome.value;

            if(/\d/.test(nome)){
                resposta.innerHTML = "Digite um nome válido";
                resposta.style.color = "red";
            } else {
                resposta.innerHTML = "";
            }
        });
    </script>

</body>
</html>