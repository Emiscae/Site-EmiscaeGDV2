<?php

    include "conexaoBD.php"; //Inclui o arquivo de conexão com o BD para consultar usuários
    session_start(); //Função para iniciar uma sessão

    $EMAIL = mysqli_real_escape_string($conn, $_POST['EMAIL']); //Filtra a entrada de dados
    $SENHA = mysqli_real_escape_string($conn, $_POST['SENHA']);

    //Query para buscar dados de Login
    $buscarLogin = "SELECT *
                    FROM USUARIO
                    WHERE EMAIL = '{$EMAIL}'
                    AND SENHA = md5('{$SENHA}') ";

    //Executa a Query
    $efetuarLogin = mysqli_query($conn, $buscarLogin);

    //Verifica se encontrou um usuário
    if ($registro = mysqli_fetch_assoc($efetuarLogin)){

        //Cria variáveis de sessão
        $_SESSION['ID']    = $registro['ID'];
        $_SESSION['NOME']  = $registro['NOME'];
        $_SESSION['EMAIL'] = $registro['EMAIL'];
        $_SESSION['PRIVILEGIO'] = $registro['PRIVILEGIO'];
        $_SESSION['logado']       = true;

        //Redireciona o usuário para a página inicial
        header("Location: index.php");
        exit();

    }
    else{
        header("Location: login.php?erroLogin=dadosInvalidos");
        exit();
    }

?>