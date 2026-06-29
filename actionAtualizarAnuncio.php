<?php include "header.php" ?>

    <?php
        $idProduto = $_GET['IDPRODUTO'];

        // Verifica o método de requisição do servidor
        if($_SERVER["REQUEST_METHOD"] == "POST"){
            
            // 1. CORREÇÃO: Pegar os dados reais enviados pelo formulário
            $TITULOPRODUTO = filtrar_entrada($_POST["TITULOPRODUTO"]);
            $DESCRICAOPRODUTO = filtrar_entrada($_POST["DESCRICAOPRODUTO"]);
            $VALORPRODUTO = filtrar_entrada($_POST["VALORPRODUTO"]);
            $CATEGORIAPRODUTO = filtrar_entrada($_POST["CATEGORIAPRODUTO"]);
            
            // Variável para controle de erros de preenchimento
            $erroPreenchimento = false;

            // Validação do campo TITULOPRODUTO
            if(empty($TITULOPRODUTO)){
                echo "<div class='alert alert-warning text-center'>
                    O campo <strong>TITULOPRODUTO</strong> é obrigatório!</div>
                ";
                $erroPreenchimento = true;
            }

            // Validação do campo DESCRICAOPRODUTO
            if(empty($DESCRICAOPRODUTO)){
                echo "<div class='alert alert-warning text-center'>
                    O campo <strong>DESCRICAOPRODUTO</strong> é obrigatório!</div>
                ";
                $erroPreenchimento = true;
            }

            // Validação do campo VALORPRODUTO
            if(empty($VALORPRODUTO)){
                echo "<div class='alert alert-warning text-center'>
                    O campo <strong>VALORPRODUTO</strong> é obrigatório!</div>
                ";
                $erroPreenchimento = true;
            }

            // Validação do campo CATEGORIAPRODUTO
            if(empty($CATEGORIAPRODUTO)){
                echo "<div class='alert alert-warning text-center'>
                    O campo <strong>CATEGORIAPRODUTO</strong> é obrigatório!</div>
                ";
                $erroPreenchimento = true;
            }

            // 1. Início da validação da FOTO (Mantenha apenas as checagens normais de tamanho/tipo)
            $diretorio = "assets/img/anuncios/";
            $tipoDaImagem = strtolower(pathinfo($_FILES["FOTOPRODUTO"]["name"], PATHINFO_EXTENSION));
            $erroUpload = false; 

            if($_FILES["FOTOPRODUTO"]["size"] != 0){
                if($_FILES["FOTOPRODUTO"]["size"] > 5000000){
                    echo "<div class='alert alert-warning text-center'>O campo FOTO deve ter tamanho máximo de 5MB!</div>";
                    $erroUpload = true;
                }
                if($tipoDaImagem != "jpg" && $tipoDaImagem != "jpeg" && $tipoDaImagem != "png" && $tipoDaImagem != "webp" && $tipoDaImagem != "avif" && $tipoDaImagem != "gif"){
                    echo "<div class='alert alert-warning text-center'>A FOTO deve estar em formato válido!</div>";
                    $erroUpload = true;
                }
                
            } else {
                echo "<div class='alert alert-warning text-center'>O campo FOTO é obrigatório!</div>";
                $erroUpload = true;
            }

            // 2. Bloco de gravação no Banco e Movimentação Única do Arquivo
            if(!$erroPreenchimento && !$erroUpload){
                include "conexaoBD.php";

                // Insere o registro inicial no banco com a foto em branco
                $atualizarProduto = "UPDATE PRODUTO
                                    SET 
                                        FOTOPRODUTO = '',
                                        TITULOPRODUTO = '$TITULOPRODUTO',
                                        VALORPRODUTO = $VALORPRODUTO,
                                        DESCRICAOPRODUTO = '$DESCRICAOPRODUTO',
                                        CATEGORIAPRODUTO = '$CATEGORIAPRODUTO'
                                    WHERE
                                        IDPRODUTO = $idProduto
                                    ";

                if(mysqli_query($conn, $atualizarProduto)){
                    // Recupera o IDPOST real criado pelo Banco de Dados
                    $idPRODUTO = $idProduto;

                    // Define o nome usando estritamente o ID do post
                    $nomeArquivoFinal = $idPRODUTO . "." . $tipoDaImagem; // Exemplo: 1.png, 2.png
                    $caminhoCompletoFoto = $diretorio . $nomeArquivoFinal;

                    // Move o arquivo de fato agora (Apenas uma vez!)
                    if(move_uploaded_file($_FILES["FOTOPRODUTO"]["tmp_name"], $caminhoCompletoFoto)){
                        
                        // Atualiza o banco com o caminho correto baseado no ID
                        $atualizarFoto = "UPDATE PRODUTO 
                                        SET FOTOPRODUTO = '$caminhoCompletoFoto' 
                                        WHERE IDPRODUTO = $idPRODUTO";

                        mysqli_query($conn, $atualizarFoto);

                        echo "<div class='container'>";
                            echo "<div class='alert alert-success text-center'><strong>ANÚNCIO #$idPRODUTO</strong> realizado com sucesso!</div>";
                            echo "
                                <div class='container mt-3 text-center'>
                                    <h3>$TITULOPRODUTO</h3>
                                    <img src='$caminhoCompletoFoto' style='max-width:300px; border-radius:10px;'>
                                    <p class='mt-3'>$DESCRICAOPRODUTO</p>
                                    <h3>$VALORPRODUTO</h3>
                                </div>
                            ";
                        echo "</div>";

                    } else {
                        echo "<div class='alert alert-danger text-center'>Erro físico ao mover a foto para a pasta.</div>";
                    }
                } else {
                    echo "<div class='alert alert-warning text-center'>Erro ao salvar dados no Banco.</div>";
                }
            }
        }
        else{
            header("location:formAnuncio.php");
            exit();
        }

        // Função para filtrar entrada de dados
        function filtrar_entrada($dado){
            $dado = trim($dado); 
            $dado = stripslashes($dado); 
            $dado = htmlspecialchars($dado); 
            return $dado;
        }
    ?>