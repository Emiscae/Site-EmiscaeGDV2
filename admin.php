<?php include "header.php" ?>
<?php include "conexaoBD.php" ?>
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

<h1 style='color: #ffffff; padding-top: 10px;'>Central Administrativa:</h1>

<div class="painel justify-content">

    <!-- Usuários --> 
    <h1 style='color: #ffffff;'>Usuários:</h1><br>
    <?php
    // Busca os Usuários ordenando pelo ID de forma decrescente
        $query = "SELECT * FROM USUARIO ORDER BY ID";
        $resultadoUser = mysqli_query($conn, $query);

        // Se houver postagens no banco, ele começa a listar
        if(mysqli_num_rows($resultadoUser) > 0):
            while($user = mysqli_fetch_assoc($resultadoUser)):
                
                // Armazena os dados de cada linha do banco em variáveis
                $idUser         = $user['ID'];
                $fotoUser       = $user['FOTO'];
                $nomeUser       = $user['NOME'];
                $emailUser      = $user['EMAIL'];
                $privilegioUser = $user['PRIVILEGIO'];

                echo "
                    <div class='linha'>
                        <a href='perfil.php?ID=$idUser'>
                            <tr>
                                <td>$idUser</td>
                                <td><img src='$fotoUser' style='width: 25px; height: 25px; border-radius: 50px; object-fit: cover;'></td>
                                <td>$nomeUser - </td>
                                <td>$emailUser - </td>
                                <td>$privilegioUser</td>
                            </tr>
                        </a>
                        <a href='editarUsuario.php?ID=$idUser' style='color: #ffffff; font-size: 1rem;'>Editar</a>
                    </div>
                    <br>
                ";
            endwhile;
        else:
            echo "<div class='alert alert-info text-center' style='color: white; margin-top: 20px;'>Nenhum Usuário encontrado!</div>";
        endif;
    ?>


    <!-- Produtos -->
    <h1 style='color: #ffffff;'>Produtos:</h1><br>
    <?php
    // Busca os produtos ordenando pelo ID de forma decrescente
        $query = "SELECT * FROM PRODUTO ORDER BY IDPRODUTO";
        $resultadoProd = mysqli_query($conn, $query);

        // Se houver postagens no banco, ele começa a listar
        if(mysqli_num_rows($resultadoProd) > 0):
            while($produto = mysqli_fetch_assoc($resultadoProd)):
                
                // Armazena os dados de cada linha do banco em variáveis
                $titulo   = $produto['TITULOPRODUTO'];
                $foto     = $produto['FOTOPRODUTO'];
                $valor    = $produto['VALORPRODUTO'];
                $id       = $produto['IDPRODUTO'];

                echo "
                    <div class='linha'>
                        <a href='visualizarAnuncio.php?IDPRODUTO=$id'>
                            <tr>
                                <td>$id</td>
                                <td><img src='$foto' style='width:25px'></td>
                                <td>$titulo - </td>
                                <td>$valor</td>
                            </tr>
                        </a>
                        <a href='editarProduto.php?IDPRODUTO=$id' style='color: #ffffff; font-size: 1rem;'>Editar</a>
                    </div>
                    <br>
                ";
            endwhile;
        else:
            echo "<div class='alert alert-info text-center' style='color: white; margin-top: 20px;'>Nenhum produto encontrada!</div>";
        endif;
    ?>

    <!-- Postagens --> 
    <h1 style='color: #ffffff;'>Postagens:</h1><br>
    <?php
    // Busca os posts ordenando pelo ID de forma decrescente
        $query = "SELECT * FROM POST ORDER BY IDPOST";
        $resultadoPost = mysqli_query($conn, $query);

        // Se houver postagens no banco, ele começa a listar
        if(mysqli_num_rows($resultadoPost) > 0):
            while($post = mysqli_fetch_assoc($resultadoPost)):
                
                // Armazena os dados de cada linha do banco em variáveis
                $idPost         = $post['IDPOST'];
                $fotoPost       = $post['FOTOPOST'];
                $tituloPost       = $post['TITULO'];
                $privacidadePost = $post['PRIVACIDADE'];

                echo "
                    <div class='linha'>
                        <a href='index.php'>
                            <tr>
                                <td>$idPost</td>
                                <td><img src='$fotoPost' style='width: 25px; height: 25px; border-radius: 50px; object-fit: cover;'></td>
                                <td>$tituloPost </td>
                            </tr>
                        </a>
                        <a href='excluirPost.php?IDPOST=$idPost' style='color: #b30000; font-size: 1rem;'>Excluir</a>
                    </div>
                    <br>
                ";
            endwhile;
        else:
            echo "<div class='alert alert-info text-center' style='color: white; margin-top: 20px;'>Nenhum Post encontrado!</div>";
        endif;
    ?>
</div>

<?php include "footer.php" ?>