<?php include "header.php"; ?>
<?php include "conexaoBD.php"; ?>

<?php
    if(isset($_GET['IDPRODUTO'])){
        $idProduto = $_GET['IDPRODUTO'];

        //QUERY para buscar o produto
        $buscarProduto = "SELECT *
                          FROM PRODUTO
                          WHERE IDPRODUTO = $idProduto
                          ";

        //Executa a QUERY
        $resProduto = mysqli_query($conn, $buscarProduto);

        //Verifica se encontrou o anúncio
        if(mysqli_num_rows($resProduto) > 0){
            //Converte o resultado em array associativo
            $produto = mysqli_fetch_assoc($resProduto);
            //Guarda a categoria para buscar os produtos relacionados
            $categoriaProduto = $produto['CATEGORIAPRODUTO'];
            $idProduto        = $produto['IDPRODUTO'];
            $fotoProduto      = $produto['FOTOPRODUTO'];
            $tituloProduto    = $produto['TITULOPRODUTO'];
            $descricaoProduto = $produto['DESCRICAOPRODUTO'];
            $valorProduto     = $produto['VALORPRODUTO'];
        }
        else{
            echo "<div class='alert alert-danger text-center'>Anúncio não encontrado!</div>";
            include "footer.php";
            exit();
        }
                
    }
    else{
        echo "<div class='alert alert-danger text-center'>ID do Anúncio não informado!</div>";
        include "footer.php";
        exit();
    }

?>

    <div class="produto">
        <img src="<?php echo "$fotoProduto" ?>" height="350" width="350" style="border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.5);">

        <div class="produto2">
            <h1 style="margin-left: 10px; margin-top: 5px;"><?php echo "$tituloProduto" ?></h1>
            
            <h1 style="margin-left: 10px;"><?php echo "$valorProduto" ?></h1>
            <p style="margin-left: 10px;">à vista</p>
            <br>
            <p style="margin-left: 10px;">Ou em até 4 vezes sem juros!</p>
            <input type="text" id="dddUser" name="dddUser" placeholder="00000-000" required style="margin-left: 10px;">
            <input type="button" value="Calcular frete" style="margin-left: 10px;">
            <br><br>
            <a href="compra.php?IDPRODUTO=<?php echo $idProduto; ?>">
                <input type="submit" value="Comprar" style="margin-left: 80px;">
            </a>
            <p style="margin-left: 8px; margin-bottom: 5px; margin-right: 8px"><?php echo "$descricaoProduto" ?></p>
        </div>
    
    </div>

    <h1 style="color: #ffffff; padding-top: 15px;">Outros produtos:</h1>
    
    <div class="loja">
        <?php
            // Busca os produtos ordenando pelo ID de forma decrescente
            $query = "SELECT * FROM PRODUTO WHERE IDPRODUTO != $idProduto ORDER BY IDPRODUTO DESC LIMIT 4";
            $resultado = mysqli_query($conn, $query);

            if(mysqli_num_rows($resultado) > 0):
                while($card = mysqli_fetch_assoc($resultado)):
                    
                    // Armazena os dados de cada linha do banco em variáveis
                    $tituloCard   = $card['TITULOPRODUTO'];
                    $fotoCard     = $card['FOTOPRODUTO'];
                    $valorCard    = $card['VALORPRODUTO'];
                    $idCard       = $card['IDPRODUTO'];
        ?>
        <!-- Card do produto -->
        <div class="card">
                <a href="visualizarAnuncio.php?IDPRODUTO=<?php echo $idCard; ?>" title="$titulo">
                    <img src="<?php echo !empty($fotoCard) ? $fotoCard : 'img/website/noIMG.jpg'; ?>" alt="<?php echo $tituloCard; ?>" title="Visualizar <?php echo $tituloCard; ?>" style="width: 150px; height: 150px; object-fit: cover;">
                </a>
                <h3><?php echo $tituloCard; ?></h3>
                <p>R$ <?php echo $valorCard; ?></p>
        </div>
        <?php 
                endwhile;
            else:
                echo "<div class='alert alert-info text-center' style='color: white; margin-top: 20px;'>Nenhum produto encontrada!</div>";
            endif;
        ?>
    </div>

<?php include "footer.php"; ?>