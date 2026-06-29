<?php
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    $hostBD = "localhost"; // Define o local do servidor de banco de dados.
    $userBD   = "root"; // Define o usuário do banco de dados (Padrão: root).
    $senhaBD  = ""; // Define a senha do banco de dados (Padrão: "" [Em branco]).
    $database = "EmiscaeGD"; // Define qual base será realizada a conexão.

    // Função do PHP para estabelecer a conexão com o banco de dados.
    $conn     = mysqli_connect($hostBD, $userBD, $senhaBD, $database);

    // Verificar se há conexão com o banco de dados.
    if(!$conn){
        echo "<p>Erro ao tentar conectar a aplicação à base de dados <strong>$database</strong>.<br></p>";
    }
    mysqli_set_charset($conn, "utf8mb4");
?>
