<?php
    include "header.php";
    include "conexaoBD.php";

    $idAdr = $_GET['IDPRODUTO'];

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

    $excluirPost = "DELETE FROM PRODUTO WHERE IDPRODUTO = $idAdr";

    if(mysqli_query($conn, $excluirPost)){
        echo "<div class='container'>
                <div class='alert alert-success text-center'><strong>PRODUTO</strong> excluído com sucesso!</div>
            </div>";
        
    }

    include "footer.php";
?>