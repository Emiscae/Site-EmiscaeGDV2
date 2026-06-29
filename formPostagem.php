<?php include "header.php"; ?>
<?php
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
    <div class="conteudo container-postagem" style="padding-bottom: 4vh;">
        <h2>Criar Postagem</h2>
        <form action="actionPostagem.php" method="POST" class="form-postagem" enctype="multipart/form-data">
            
            <div class="form-group">
                <label for="TITULO">Defina o Título da postagem</label>
                <input type="text" id="TITULO" name="TITULO" placeholder="Digite o Título" required>
            </div>

            <div class="form-group">
                <label for="FOTOPOST">Envie uma foto</label>
                <input type="file" id="FOTOPOST" name="FOTOPOST" accept="image/*" required>
            </div>

            <div class="form-group">
                <label for="CONTEUDO">Conteúdo da Postagem</label>
                <textarea id="CONTEUDO" name="CONTEUDO" placeholder="Digite o Conteúdo" required></textarea>
            </div>

            <input type="submit" value="Enviar">

        </form>
    </div>
<?php include "footer.php"; ?>