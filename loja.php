<?php include "header.php"; ?>
<?php include "conexaoBD.php"; ?>

    
    <?php
        if(isset($_SESSION['logado']) && $_SESSION['logado'] === true && $PRIVILEGIO == "admin"){
            echo "<a href='formAnuncio.php'><input type='button' value='Criar Anúncio' style='margin-bottom: 8px;  width: 255px; margin-top: 25px; font-size: 16px;'></a>";
        }
        echo "<h1 style='color: #ffffff;'>Produtos:</h1>
                <div class='loja'>";

        // Busca os produtos ordenando pelo ID de forma decrescente
        $query = "SELECT * FROM PRODUTO ORDER BY IDPRODUTO DESC";
        $resultado = mysqli_query($conn, $query);

        // Se houver postagens no banco, ele começa a listar
        if(mysqli_num_rows($resultado) > 0):
            while($post = mysqli_fetch_assoc($resultado)):
                
                // Armazena os dados de cada linha do banco em variáveis
                $titulo   = $post['TITULOPRODUTO'];
                $foto     = $post['FOTOPRODUTO'];
                $valor    = $post['VALORPRODUTO'];
                $id       = $post['IDPRODUTO'];
    ?>

        <!-- Card do produto -->
        <div class="card">
                <a href="visualizarAnuncio.php?IDPRODUTO=<?php echo $id; ?>" title="$titulo">
                    <img src="<?php echo !empty($foto) ? $foto : 'img/website/noIMG.jpg'; ?>" alt="<?php echo $titulo; ?>" title="Visualizar <?php echo $titulo; ?>" style="width: 150px; height:150px; object-fit: cover;">
                </a>
                <h3><?php echo $titulo; ?></h3>
                <p>R$ <?php echo $valor; ?></p>
        </div>
    
    <?php 
            endwhile;
        else:
            echo "<div class='alert alert-info text-center' style='color: white; margin-top: 20px;'>Nenhum produto encontrada!</div>";
        endif;
    ?>
    </div>

<?php include "footer.php"; ?>