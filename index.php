<?php include "header.php"; ?>
<?php include "conexaoBD.php"; ?>

    <?php
        if(isset($_SESSION['logado']) && $_SESSION['logado'] === true && $PRIVILEGIO == "admin"){
            echo "<a href='formPostagem.php'><input type='button' value='Criar Postagem' style='margin-left: 10px; width: 255px; margin-top: 25px; font-size: 16px;'></a>";
        }
    ?>

    <?php
        // Busca as postagens ordenando pelo ID de forma decrescente
        $query = "SELECT * FROM POST ORDER BY IDPOST DESC";
        $resultado = mysqli_query($conn, $query);

        // Se houver postagens no banco, ele começa a listar
        if(mysqli_num_rows($resultado) > 0):
            while($post = mysqli_fetch_assoc($resultado)):
                
                // Armazena os dados de cada linha do banco em variáveis
                $titulo    = $post['TITULO'];
                $conteudo  = $post['CONTEUDO'];
                $foto      = $post['FOTOPOST'];
                $idUsuario = $post['IDUSUARIO'];

                $query2 = "SELECT * FROM USUARIO WHERE ID = $idUsuario";
                $resultado2 = mysqli_query($conn, $query2);
                $post2 = mysqli_fetch_assoc($resultado2);

                $nomeUsuario = $post2['NOME'];
                $fotoUsuario = $post2['FOTO'];
    ?>
                <div class="conteudo" style="min-height: 680px; padding-bottom: 40px; margin-bottom: 10px; margin-top: 30px;">
                    
                    <div class="titulo">
                        <?php
                        echo $titulo; 
                        ?>
                        
                    </div>
                    <div class="usuario-post">
                        <?php echo "<img style='width: 32px; height: 32px; border-radius: 25px; object-fit: cover;' src='$fotoUsuario'>"; ?>
                        <a href="perfil.php?ID=<?php echo $idUsuario; ?>">
                            <h1 style="font-size: 1rem; color: #ffffff;"><?php echo "$nomeUsuario"; ?></h1>
                        </a>
                    </div> <!--<div class="backImage">-->
                    <img src="<?php echo !empty($foto) ? $foto : 'img/website/noIMG.jpg'; ?>" width="470" height="470" style="border-radius: 5px; object-fit: cover;">
                    <!--</div>-->
                    
                    <div class="comentarios">
                        <h2 style="margin-left: 10px;">Comentários:</h2>
                        <div class="user">
                            <img src="img/pfp3.jpg" height="35" width="35" style="margin-left: 10px; border-radius: 100%; margin-top: 7px;">
                            <div class="texto"><p>Pocoyo<br>🎉🎉🎉</p></div>
                        </div>
                        <div class="user">
                            <img src="img/pfp4.jpg" height="35" width="35" style="margin-left: 10px; border-radius: 100%; margin-top: 7px;">
                            <div class="texto"><p>Uniqua<br>❤❤❤</p></div>
                        </div>
                        <div class="enviarComentario">
                            <input type="text" id="dddUser" name="dddUser" placeholder="Escreva um comentário..." required style="margin-left: 10px; width: 255px; margin-top: 190px;">
                            <input type="button" value="Enviar comentário" style="margin-left: 10px; width: 255px;">
                        </div>
                    </div>
                    
                    <div style="color: #ffffff; font-size: 24px; padding-top: 15px; grid-column: span 2; width: 100%; box-sizing: border-box;">
                        <?php echo $conteudo; ?>
                    </div>
                    
                </div>
    <?php 
            endwhile;
        else:
            echo "<div class='alert alert-info text-center' style='color: white; margin-top: 20px;'>Nenhuma postagem encontrada!</div>";
        endif;
    ?>

<?php include "footer.php"; ?>