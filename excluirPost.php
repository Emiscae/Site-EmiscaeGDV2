<?php
    include "header.php";
    include "conexaoBD.php";

    $idAdr = $_GET['IDPOST'];

    if(isset($_SESSION['logado']) && $_SESSION['logado'] === true){
        if($PRIVILEGIO != "admin"){
            header("Location: index.php");
            exit();
        }
    }
    else{
        header("Location: index.php");
        exit();
    }

    $excluirPost = "DELETE FROM POST WHERE IDPOST = $idAdr";

    if(mysqli_query($conn, $excluirPost)){
        echo "<div class='container'>
                <div class='alert alert-success text-center'><strong>POST</strong> excluído com sucesso!</div>
            </div>";
        
    }

    include "footer.php";
?>