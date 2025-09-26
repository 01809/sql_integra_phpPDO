<?php

$host = 'localhost';
$user = 'root';
$db = 'cadastro_clientes';
$p = '';


$dsn = "mysql:host=$host;dbname=$db";


try {
    $pdo = new PDO($dsn, $user, $p);
} 
catch (\PDOException $e) {

   die("erro". $e->getMessage());
   
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"];
    $preco = $_POST["preco"];
    $estoque = $_POST["estoque"];

    $sql = "INSERT INTO produtos (nome, preco, estoque) VALUES (?, ?, ?)";


    $stmt = $pdo->prepare($sql);


    try {
        $stmt->execute([$nome, $preco, $estoque]);
      
    
    } catch (PDOException $e) {
        die("Erro " . $e->getMessage());
       
    }
}
     
?>   




<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulário Produtos</title>
</head>
<body>

    <style>
        body{
            padding: 20px;
            max-width:  120vw;
        }

        form{
            display: grid;
            gap: 20px;
            padding: 10px;
            margin-left: 46%;
            color: white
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

<!--
    http://localhost/phpmyadmin/index.php?route=/table/recent-favorite&db=cadastro_clientes&table=produtos
`id` int(11) NOT NULL,
  `nome` int(30) NOT NULL,
  `idade` int(11) NOT NULL,
  `email` int(11) NOT NULL,
  `data_cadastro` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;-->

    <form action="" method="post">

        <label for="idf">
            <input type="text" name="idf" placeholder="Máximo suportado 11" maxlength="11">
        </label>

        <label for="nome">
  <input type="text" name="nome" placeholder="Digite seu nome" id="nome">
        </label>

        <label for="preco">
            <input type="number" name="preco" placeholder="Digite o preco">
        </label>

        <label for="estoque">
  <input type="number" name="estoque" placeholder="Estoque">
        </label>

   
        <button type="submit" onclick="valida()">Cadastro</button>
    </form>
   <div id="res"></div>
    <script>

const inputNome = document.getElementById('nome');
        const resposta = document.getElementById('res');

       inputNome.addEventListener('input', ()=>{
        const nome = inputNome.value;

        if(/\d/.test(nome)){
            resposta.innerHTML =  `Digite um nome válido`;

        }
        else{
            respossta.innerHTML = ``;
            resposta.style.display = "none";
        }
       })

       
    </script>


</body>
</html>