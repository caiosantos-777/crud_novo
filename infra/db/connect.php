<!-- Variáveis para que o código acesse o banco de dados -->

<?php

    $host = "localhost";
    $user = "root";
    $pass = "root";
    $db = "sistema_simples_m1";


    <!-- aqui, conectamos com o banco de dados  -->

    $conn = new mysqli($host,$user,$pass,$db);

    if($conn->connect_error){
        die("Erro na conexão!");
    }else{
        echo "<script>console.log('Banco conectado com sucesso!')</script>";
    };

?>