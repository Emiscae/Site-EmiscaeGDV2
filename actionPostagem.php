<?php include "header.php" ?>

    <?php
        // Verifica o método de requisição do servidor
        if($_SERVER["REQUEST_METHOD"] == "POST"){
            
            // 1. CORREÇÃO: Pegar os dados reais enviados pelo formulário
            $TITULO = filtrar_entrada($_POST["TITULO"]);
            $CONTEUDO = filtrar_entrada($_POST["CONTEUDO"]);
            
            // Variável booleana para controle de erros de preenchimento
            $erroPreenchimento = false;

            // Validação do campo TITULO
            if(empty($TITULO)){
                echo "<div class='alert alert-warning text-center'>
                    O campo <strong>TITULO</strong> é obrigatório!</div>
                ";
                $erroPreenchimento = true;
            }

            if(empty($CONTEUDO)){
                echo "<div class='alert alert-warning text-center'>
                    O campo <strong>CONTEUDO</strong> é obrigatório!</div>
                ";
                $erroPreenchimento = true;
            }

            // 1. Início da validação da FOTO (Mantenha apenas as checagens normais de tamanho/tipo)
            $diretorio = "assets/img/posts/";
            $tipoDaImagem = strtolower(pathinfo($_FILES["FOTOPOST"]["name"], PATHINFO_EXTENSION));
            $erroUpload = false; 

            if($_FILES["FOTOPOST"]["size"] != 0){
                if($_FILES["FOTOPOST"]["size"] > 5000000){
                    echo "<div class='alert alert-warning text-center'>O campo FOTO deve ter tamanho máximo de 5MB!</div>";
                    $erroUpload = true;
                }
                if($tipoDaImagem != "jpg" && $tipoDaImagem != "jpeg" && $tipoDaImagem != "png" && $tipoDaImagem != "webp" && $tipoDaImagem != "avif" && $tipoDaImagem != "gif"){
                    echo "<div class='alert alert-warning text-center'>A FOTO deve estar em formato válido!</div>";
                    $erroUpload = true;
                }
                
                // ATENÇÃO: NÃO COLOQUE NENHUM "move_uploaded_file" AQUI!
            } else {
                echo "<div class='alert alert-warning text-center'>O campo FOTO é obrigatório!</div>";
                $erroUpload = true;
            }

            // 2. Bloco de gravação no Banco e Movimentação Única do Arquivo
            if(!$erroPreenchimento && !$erroUpload){
                include "conexaoBD.php";

                // Insere o registro inicial no banco com a foto em branco
                $inserirPostagem = "INSERT INTO POST (FOTOPOST, TITULO, CONTEUDO, IDUSUARIO, PRIVACIDADE)
                                    VALUES ('', '$TITULO', '$CONTEUDO', '$ID', 'publico')";

                if(mysqli_query($conn, $inserirPostagem)){
                    // Recupera o IDPOST real criado pelo Banco de Dados
                    $idPOST = mysqli_insert_id($conn);

                    // Define o nome usando estritamente o ID do post
                    $nomeArquivoFinal = $idPOST . "." . $tipoDaImagem; // Exemplo: 1.png, 2.png
                    $caminhoCompletoFoto = $diretorio . $nomeArquivoFinal;

                    // Move o arquivo de fato agora (Apenas uma vez!)
                    if(move_uploaded_file($_FILES["FOTOPOST"]["tmp_name"], $caminhoCompletoFoto)){
                        
                        // Atualiza o banco com o caminho correto baseado no ID
                        $atualizarFoto = "UPDATE POST 
                                        SET FOTOPOST = '$caminhoCompletoFoto' 
                                        WHERE IDPOST = $idPOST";

                        mysqli_query($conn, $atualizarFoto);

                        echo "<div class='container'>";
                            echo "<div class='alert alert-success text-center'><strong>POSTAGEM #$idPOST</strong> realizada com sucesso!</div>";
                            echo "
                                <div class='container mt-3 text-center'>
                                    <h3>$TITULO</h3>
                                    <img src='$caminhoCompletoFoto' style='max-width:300px; border-radius:10px;'>
                                    <p class='mt-3'>$CONTEUDO</p>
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
            header("location:formPostagem.php");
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