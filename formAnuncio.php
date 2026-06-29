<?php include "header.php"; ?>
<?php
    if(isset($_SESSION['logado']) && $_SESSION['logado'] === true){
        if($PRIVILEGIO != "admin"){
            header("Location: loja.php");
            exit();
        }
    }
    else{
        header("Location: loja.php");
        exit();
    }
?> 	
    <div class="conteudo container-postagem" style="padding-bottom: 4vh;">
        <h2>Criar Anuncio</h2>
        <form action="actionAnuncio.php" method="POST" class="form-postagem" enctype="multipart/form-data">
            
            <div class="form-group">
                <label for="TITULOPRODUTO">Defina o Título do Produto</label>
                <input type="text" id="TITULOPRODUTO" name="TITULOPRODUTO" placeholder="Digite o Título" required>
            </div>

            <div class="form-group">
                <label for="FOTOPRODUTO">Envie uma foto</label>
                <input type="file" id="FOTOPRODUTO" name="FOTOPRODUTO" accept="image/*" required>
            </div>

            <div class="form-group">
                <label for="VALORPRODUTO">Valor do Produto</label>
                <input type="text" class="form-control" id="VALORPRODUTO" placeholder="Valor do Produto" name="VALORPRODUTO">
            </div>

            <div class="form-group">
                <label for="DESCRICAOPRODUTO">Descrição do produto</label>
                <textarea id="DESCRICAOPRODUTO" name="DESCRICAOPRODUTO" placeholder="Digite a Descrição" required></textarea>
            </div>

            <div class="form-group">
                <label for="CATEGORIAPRODUTO">Categoria do Produto</label>
                <select class="form-select" id="CATEGORIAPRODUTO" name="CATEGORIAPRODUTO" style="width: 160px;" placeholder="Selecione uma Categoria">
                    <option value="Vestuário">Vestuário</option>
                    <option value="Pelúcias">Pelúcias</option>
                    <option value="Outra">Outra</option>
                </select>
            </div>

            <input type="submit" value="Enviar">

        </form>
    </div>


<?php include "footer.php"; ?>