<?php
    include "header.php";
    include "conexaoBD.php";
?>

    <div class="perfil">
        <?php
        $idUser = $_GET['ID'];

        $queryUser = "SELECT * FROM USUARIO WHERE ID = $idUser";
        $resultadoUser = mysqli_query($conn, $queryUser);
        $user = mysqli_fetch_assoc($resultadoUser);

        $nomeUser = $user['NOME'];
        $fotoUser = $user['FOTO'];

        ?>

        <img src="<?php echo $fotoUser; ?>" style="height: 250px; width: 250px; border-radius: 150px; object-fit: cover;">
        <h3 style="color: #ffffff; font-size: 3rem; padding-top: 60px;"><?php echo $nomeUser; ?></h3>
        
    </div>

    <?php
        if(isset($_SESSION['logado']) && $_SESSION['logado'] === true && $PRIVILEGIO == "admin"){
            echo "<a href='admin.php'><input type='button' value='Central Administrativa' style='margin-left: 10px; width: 255px; margin-top: 25px; font-size: 16px;'></a>";
        }
        if(isset($_SESSION['logado']) && $_SESSION['logado'] === true && $idUser == $_SESSION['ID']){
            echo "<a href='editarUsuario.php?ID=<?php echo $idUser; ?>'>
                    <input type='button' value='Editar Conta' style='margin-left: 10px; width: 255px; margin-top: 5px; font-size: 16px; background-color: #d4cd00;'></a>
                </a>";
        }
    ?>
    
    <?php
    // Busca as postagens ordenando pelo ID de forma decrescente
    $query = "SELECT * FROM POST WHERE IDUSUARIO = $idUser ORDER BY IDPOST DESC";
    $resultado = mysqli_query($conn, $query);

    // Se houver postagens no banco, ele começa a listar
    if(mysqli_num_rows($resultado) > 0):
        while($post = mysqli_fetch_assoc($resultado)):
                
            // Armazena os dados de cada linha do banco em variáveis
            $titulo    = $post['TITULO'];
            $conteudo  = $post['CONTEUDO'];
            $foto      = $post['FOTOPOST'];
    ?>

    <div class="conteudo" style="min-height: 680px; padding-bottom: 40px; margin-bottom: 10px; margin-top: 30px;">
                    
        <div class="titulo">
            <?php
            echo $titulo; 
            ?>
                        
        </div>
        <div class="usuario-post">
            <?php echo "<img style='width: 32px; height: 32px; border-radius: 25px; object-fit: cover;' src='$fotoUser'>"; ?>
            <a href="perfil.php?ID=<?php echo $idUser; ?>">
                <h1 style="font-size: 1rem; color: #ffffff;"><?php echo "$nomeUser"; ?></h1>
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
                <div class="texto"><p>Puppet<br>❤❤❤</p></div>
            </div>
            <div class="enviarComentario">
                <input type="text" id="dddUser" name="dddUser" placeholder="Escreva um comentário..." required style="margin-left: 10px; width: 255px; margin-top: 235px;">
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
            echo "<div class='alert alert-info text-center' style='color: white; margin-top: 20px; font-size: 2rem;'>Nenhuma postagem encontrada!</div>";
        endif;
    ?>

<?php include "footer.php" ?>