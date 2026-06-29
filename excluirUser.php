<?php
    include "header.php";
    include "conexaoBD.php";

    $idAdr = $_GET['ID'];

    if(isset($_SESSION['logado']) && $_SESSION['logado'] === true){
        if($PRIVILEGIO != "admin"){
            if($idAdr != $_SESSION['ID']){
                header("Location: index.php");
                exit();
            }
        }
    }
    else{
        header("Location: index.php");
        exit();
    }

    $excluirUsuario = "DELETE FROM USUARIO WHERE ID = $idAdr";

    if(mysqli_query($conn, $excluirUsuario)){
        session_start(); //Inicia uma sessão
        session_unset(); //Apaga os registros da sessão
        session_destroy(); //Destrói a sessão
        
        echo "<div class='container'>
                <div class='alert alert-success text-center'><strong>USUÁRIO</strong> excluído com sucesso!</div>
            </div>";
        
    }

    include "footer.php";
?>