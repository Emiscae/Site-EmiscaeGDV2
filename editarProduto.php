<?php include "header.php"; ?>
<?php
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
?>
    <div class="cadastro" style="padding-bottom: 4vh; width: 300px;">
        <h2>Atualizar Produto</h2>
        <form action="actionAtualizarAnuncio.php?IDPRODUTO=<?php echo $idAdr; ?>" method="POST" class="form-postagem" enctype="multipart/form-data">
            
            <label for="TITULOPRODUTO">Defina o Título do Produto</label>
            <input type="text" id="TITULOPRODUTO" name="TITULOPRODUTO" placeholder="Digite o Título" required style="width: 20px;">

            <label for="FOTOPRODUTO">Envie uma foto</label>
            <input type="file" id="FOTOPRODUTO" name="FOTOPRODUTO" accept="image/*" required style="width: 230px;">

            <label for="VALORPRODUTO">Valor do Produto</label>
            <input type="text" class="form-control" id="VALORPRODUTO" placeholder="Valor do Produto" name="VALORPRODUTO" style="width: 230px;">

            <label for="DESCRICAOPRODUTO">Descrição do produto</label>
            <textarea id="DESCRICAOPRODUTO" name="DESCRICAOPRODUTO" placeholder="Digite a Descrição" required style="width: 230px;"></textarea>

            <label for="CATEGORIAPRODUTO">Categoria do Produto</label>
            <select class="form-select" id="CATEGORIAPRODUTO" name="CATEGORIAPRODUTO" style="width: 230px;" placeholder="Selecione uma Categoria">
                <option value="Vestuário">Vestuário</option>
                <option value="Pelúcias">Pelúcias</option>
                <option value="Outra">Outra</option>
            </select>

            <input type="submit" value="Atualizar">

        </form>
        <a href="excluirProduto.php?IDPRODUTO=<?php echo $idAdr; ?>">
            <input type='button' value='Excluir Produto' style='width: 230px; height: 56px; font-size: 16px; background-color: #b30000;'></a>
        </a>
    </div>
    <?php include "footer.php"; ?>