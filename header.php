<?php
    ob_start();

    error_reporting(0); //Desabilita alertas de erros de execução
    session_start();

    if(isset($_SESSION['logado']) && $_SESSION['logado'] === true){ //Verifica se há sessão ativa
        $ID         = $_SESSION['ID']; //Armazenar as variáveis de sessão em variáveis PHP
        $NOME       = $_SESSION['NOME'];
        $EMAIL      = $_SESSION['EMAIL'];
        $PRIVILEGIO = $_SESSION['PRIVILEGIO'];

        $NOMECOMPLETO = explode(' ', $NOME); //Usa a função explode para fragmentar o nome do usuário
        $PRIMEIRONOME = $NOMECOMPLETO[0]; //Armazena na variável o primeiro [0] fragmento do nome do usuário
    }

?>

<!DOCTYPE html>
<html lang="pt-br">
    <?php
        // Configura fuso horário para America/São Paulo.
        date_default_timezone_set('America/Sao_Paulo')
    ?>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>EmiscaeGD</title>
        <link rel="stylesheet" href="css/estilo.css">
        <link rel="stylesheet" href="css/estiloConteudo.css">
    </head>
    <?php
        if(isset($_SESSION['logado']) && $_SESSION['logado'] === true){
            echo "
                <body>
                    <div class='header'>
                        <nav style='width: 825px;'>
                            <a href='index.php'>
                                <img src='img/04-2.png' width='200' height='40' style='padding: 6px;'>
                            </a>
                            
                            <ul>
                                <li><a href='index.php' title='Retornar à Página Inicial' class='active'>Página Inicial</a></li>
                                <li><a href='loja.php'>Loja</a></li>
                                <li><a href='perfil.php?ID=$ID' style='padding: 17px;'>Olá, $PRIMEIRONOME!</a></li>
                            </ul>
                            
                            <a href='logout.php'>
                                <img src='img/logout.png' width='25' height='25' style='padding-left: 0px; padding-right: 15px; padding-top: 15px;'>
                            </a>
                            
                        </nav>
                    </div>
            ";
        }
        else{
            echo "
                <body>
                    <div class='header'>
                        <nav style='width: 825px;'>
                            <a href='index.php'>
                                <img src='img/04-2.png' width='200' height='40' style='padding: 6px;'>
                            </a>
                            
                            <ul style='margin-right: 90px;'>
                                <li><a href='index.php' title='Retornar à Página Inicial' class='active'>Página Inicial</a></li>
                                <li><a href='loja.php'>Loja</a></li>
                                <li><a href='login.php'>Login</a></li>
                            </ul>
                            
                        </nav>
                    </div>
            ";
        }
    ?>
    