<?php include "header.php" ?>
<?php include "conexaoBD.php" ?>

<?php
$idProduto = $_GET['IDPRODUTO'];

$query = "SELECT * FROM PRODUTO WHERE IDPRODUTO = " . intval($idProduto);
    $resultado = mysqli_query($conn, $query);
    
    if ($resultado && mysqli_num_rows($resultado) > 0) {
        $produto = mysqli_fetch_assoc($resultado);
        $tituloProduto = $produto['TITULOPRODUTO'];
        $valorProduto  = $produto['VALORPRODUTO'];
        $fotoProduto   = $produto['FOTOPRODUTO'];
    }
?>

<form action="#actionFinalizarCompra.php" method="POST">
    
    <input type="hidden" name="IDPRODUTO" value="<?php echo $idProduto; ?>">

    <div class="container-compra">
        
        <div class="bloco-checkout">
            <h2 style="color: #ffffff; text-align: left; margin-bottom: 20px; font-size: 22px;">1. Endereço de Entrega</h2>
            
            <div class="form-endereco">
                <div class="campo-full" style="max-width: 200px;">
                    <label for="cep">CEP:</label>
                    <input type="text" id="cep" name="cep" maxlength="9" placeholder="00000-000" required>
                </div>

                <div class="campo-full">
                    <label for="rua">Rua/Logradouro:</label>
                    <input type="text" id="rua" name="rua" readonly style="background-color: rgba(255,255,255,0.85);">
                </div>

                <div>
                    <label for="bairro">Bairro:</label>
                    <input type="text" id="bairro" name="bairro" readonly style="background-color: rgba(255,255,255,0.85);">
                </div>
                <div>
                    <label for="cidade">Cidade:</label>
                    <input type="text" id="cidade" name="cidade" readonly style="background-color: rgba(255,255,255,0.85);">
                </div>

                <div style="max-width: 100px;">
                    <label for="uf">Estado (UF):</label>
                    <input type="text" id="uf" name="uf" readonly style="background-color: rgba(255,255,255,0.85); text-align: center;">
                </div>
            </div>
        </div>

        <div class="bloco-checkout resumo-pedido">
            <div style="width: 100%;">
                <h2 style="font-size: 22px; margin-bottom: 20px; text-align: left;">2. Resumo do Pedido</h2>
                
                <div style="display: flex; gap: 15px; margin-bottom: 20px; background: rgba(0,0,0,0.15); padding: 10px; border-radius: 8px;">
                    <img src="<?php echo !empty($fotoProduto) ? $fotoProduto : 'img/website/noIMG.jpg'; ?>" style="width: 80px; height: 80px; object-fit: cover; border-radius: 6px;">
                    <div style="text-align: left; display: flex; flex-direction: column; justify-content: center;">
                        <span style="font-size: 16px; font-weight: bold;"><?php echo $tituloProduto; ?></span>
                        <span style="color: #dfcbf2; margin-top: 5px;">Qtd: 1x</span>
                    </div>
                </div>

                <hr style="border: 0; border-top: 1px solid rgba(255,255,255,0.2); margin: 15px 0;">
                
                <div style="display: flex; justify-content: space-between; font-size: 16px; margin-bottom: 10px;">
                    <span>Produto:</span>
                    <span>R$ <?php echo number_format((float)$valorProduto, 2, ',', '.'); ?></span>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 16px; margin-bottom: 15px;">
                    <span>Frete:</span>
                    <span style="color: #a2f2a2; font-weight: bold;">Grátis</span>
                </div>

                <hr style="border: 0; border-top: 1px solid rgba(255,255,255,0.2); margin: 15px 0;">

                <div style="display: flex; justify-content: space-between; font-size: 20px; font-weight: bold;">
                    <span>Total:</span>
                    <span style="color: #dfcbf2;">R$ <?php echo number_format((float)$valorProduto, 2, ',', '.'); ?></span>
                </div>
            </div>

            <button type="submit" class="btn-finalizar">Finalizar Compra</button>
        </div>

    </div>
</form>

<script src="js/CEP.js"></script>

<?php include "footer.php" ?>