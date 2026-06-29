<?php include "header.php" ?>

    <?php

        // Verifica o método de requisição do servidor
        if($_SERVER["REQUEST_METHOD"] == "POST"){
            // Define o bloco de variáveis para armazenar as informações recebidas do formulário
            $FOTO = $CONFIRMARSENHA = $EMAIL = $NOME = $SENHA = $DATANASCIMENTO = "";

            // Variável booleana para controle de erros de preenchimento
            $erroPreenchimento = false;

            // Validação do campo nomeUsuario
            // Utiliza a função empty() para verificar se o campo está vazio
            if(empty($_POST["NOME"])){
                echo "<div class='alert alert-warning text-center'>
                    O campo <strong>NOME</strong> é obrigatório!</div>
                ";
                $erroPreenchimento = true;
            }
            else{
                // Filtra e armazena o valor na variável
                $NOME = filtrar_entrada($_POST["NOME"]);
            
                // Utiliza a função preg_match() para verificar se há apenas letras no nome 
                if(!preg_match('/^[\p{L} ]+$/u', $NOME)){
                    echo "<div class='alert alert-warning text center1> O campo <strong>NOME</strong>
                        deve conter APENAS LETRAS!";
                    $erroPreenchimento = true;
                }
            }

            // Validação do campo DATANASCIMENTO
            // Utiliza a função empty() para verificar se o campo está vazio
            if(empty($_POST["DATANASCIMENTO"])){
                echo "<div class='alert alert-warning text-center'>
                    O campo <strong>DATA DE NASCIMENTO</strong> é obrigatório!</div>
                ";
                $erroPreenchimento = true;
            }
            else{
                // Filtra e armazena o valor na variável
                $DATANASCIMENTO = filtrar_entrada($_POST["DATANASCIMENTO"]);
            
                // Usa a função strlen() para verificar o comprimento da string DATANASCIMENTO
                if(strlen($DATANASCIMENTO) == 10){
                    // Aplicar a funçâo substr() para gerar substrings e armazenar dia, mês e ano de nascimento
                    $DIANASCIMENTO = substr($DATANASCIMENTO, 8, 2);
                    $MESNASCIMENTO = substr($DATANASCIMENTO, 5, 2);
                    $ANONASCIMENTO = substr($DATANASCIMENTO, 0, 4);
                    
                    //Usa a função checkdate() para verificar se a data é valida
                    if(!checkdate($MESNASCIMENTO, $DIANASCIMENTO, $ANONASCIMENTO)){
                        echo "<div class='alert alert-warning text-center'><strong>DATA INVÁlIDA!</strong></div>";
                        $erroPreenchimento = true;
                    }

                }
                else{
                    echo "A data possui " . strlen($DATANASCIMENTO) . " caracteres!";
                }


            }

            // Validação do campo EMAIL
            // Utiliza a função empty() para verificar se o campo está vazio
            if(empty($_POST["EMAIL"])){
                echo "<div class='alert alert-warning text-center'>
                    O campo <strong>EMAIL</strong> é obrigatório!</div>
                ";
                $erroPreenchimento = true;
            }
            else{
                // Filtra e armazena o valor na variável
                $EMAIL = filtrar_entrada($_POST["EMAIL"]);
            }

            // Validação do campo SENHA
            // Utiliza a função empty() para verificar se o campo está vazio
            if(empty($_POST["SENHA"]) || empty($_POST["CONFIRMARSENHA"])){
                echo "<div class='alert alert-warning text-center'>
                    O campo <strong>SENHA</strong> é obrigatório!</div>
                ";
                $erroPreenchimento = true;
            }
            else{
                // Filtra e armazena o valor na variável.
                $SENHA = md5(filtrar_entrada($_POST["SENHA"]));
                $CONFIRMARSENHA = md5(filtrar_entrada($_POST["CONFIRMARSENHA"]));

                if($SENHA != $CONFIRMARSENHA){
                    echo "<div class='alert alert-warning text-center'>
                        As <strong>SENHAS</strong> informadas são diferentes!</div>
                    ";
                    $erroPreenchimento = true;
                }
            }

            // Início da validação da FOTO.
            /*$diretorio    = "assets/img/"; // Define para qual diretório as imagens são movidas.
            $FOTO  = $diretorio . basename($_FILES['FOTO']['name']); // Montar o nome a ser salvo no banco de dados.
            $tipoDaImagem = strtolower(pathinfo($FOTO, PATHINFO_EXTENSION)); // Pega o tipo do arquivo em letras minúsculas.*/ 
            $diretorio = "assets/img/users/";
            $tipoDaImagem = strtolower(pathinfo($_FILES["FOTO"]["name"], PATHINFO_EXTENSION));

            $erroUpload   = false; // Variável para controle de erro do upload da foto.

            // Verificar se o tamanho do arquivo é diferente de 0.
            if($_FILES["FOTO"]["size"] != 0){
                
                // Verifica se o tamanho do arquivo é maior que 5MB - Medida em bytes.
                if($_FILES["FOTO"]["size"] > 5000000){
                    echo "<div class='alert alert-warning text-center'>
                        O campo <strong>FOTO</strong> deve ter tamanho máximo de 5MB!</div>
                    ";
                    $erroUpload = true;
                }

                // Verifica se a foto está mps formatos JPG, JPEG, PNG ou WEBP
                if($tipoDaImagem != "jpg" && $tipoDaImagem != "jpeg" && $tipoDaImagem != "png" && $tipoDaImagem != "webp" && $tipoDaImagem != "avif" && $tipoDaImagem != "gif"){
                    echo "<div class='alert alert-warning text-center'>
                        A <strong>FOTO</strong> deve estar em AVIF, JPG, JPEG, PNG ou WEBP!</div>
                    ";
                    $erroUpload = true;
                }

                // Verifica se a imagem foi movida para o diretório (assets/img), utilizando a função move_uploaded_file().
                /*if(!move_uploaded_file($_FILES["FOTO"]["tmp_name"], $FOTO)){
                    echo "<div class='alert alert-warning text-center'>
                        <strong>ERRO</strong> ao tentar mover a foto ao diretório $diretorio!</div>
                    ";
                    echo "<pre>";
                    var_dump(error_get_last());
                    var_dump(is_writable($diretorio));
                    var_dump($FOTO);
                    echo "</pre>";
                    $erroUpload = true;
                }*/

            }
            else{
                echo "<div class='alert alert-warning text-center'>
                    O campo <strong>FOTO</strong> é obrigatório!</div>
                ";
                $erroUpload = true;
            }

            // Se não houver erro de preenchimento e upload da foto.
            if(!$erroPreenchimento && !$erroUpload){

                // Criar uma variável para armazenar a QUERY que realiza a inserção de dados do Usuário na tabela Usuarios.
                /*$inserirUsuario = "INSERT INTO Usuarios (FOTO, NOME, DATANASCIMENTO, EMAIL, SENHA, PRIVILEGIO)
                                    VALUES ('$FOTO', '$NOME', '$DATANASCIMENTO', '$EMAIL', '$SENHA', 'usuario')";*/
                $inserirUsuario = "INSERT INTO USUARIO (FOTO, NOME, DATANASCIMENTO, EMAIL, SENHA, PRIVILEGIO)
                VALUES ('', '$NOME', '$DATANASCIMENTO', '$EMAIL', '$SENHA', 'usuario')";

                // Inclui o arquivo de conexão com o banco de dados.
                include "conexaoBD.php";

                /*echo "<pre>$inserirUsuario</pre>";*/

                // Se conseguir a QUERY para inserção, exibe alerta de sucesso e a tabla com os dados informados.
                // A função mysqli_query executa operações no Banco de Dados.
                if(mysqli_query($conn, $inserirUsuario)){
                    $idUsuario = mysqli_insert_id($conn);

                    $FOTO = $diretorio . $idUsuario . "." . $tipoDaImagem;

                    if(move_uploaded_file($_FILES["FOTO"]["tmp_name"], $FOTO)){
                        $atualizarFoto = "UPDATE USUARIO
                                        SET FOTO='$FOTO'
                                        WHERE ID=$idUsuario";

                        mysqli_query($conn, $atualizarFoto);

                        echo "<div class='container'>";
                            echo "<div class='alert alert-success text-center'><strong>USUÁRIO</strong> cadastrado com sucesso!</div>";
                            echo "
                                <div class='container mt-3'>
                                    <div class='container mt-3 mb-3 text-center'>
                                        <img src='$FOTO' style='width:150px' title='Foto de $NOME'>
                                    </div>
                                    <table class='table'>
                                        <tr>
                                            <th>NOME</th>
                                            <td>$NOME</td>
                                        </tr>
                                        <tr>
                                            <th>DATA DE NASCIMENTO</th>
                                            <td>$DIANASCIMENTO/$MESNASCIMENTO/$ANONASCIMENTO</td>
                                        </tr>
                                        <tr>
                                            <th>EMAIL</th>
                                            <td>$EMAIL</td>
                                        </tr>
                                        <tr>
                                            <th>SENHA</th>
                                            <td>$SENHA</td>
                                        </tr>

                                    </table>
                                </div>
                            ";
                        echo "</div>";
                    }
                }
                else{
                    echo "<div class='alert alert-warning text-center'>
                        <strong>ERRO</strong> ao tentar inserir dados do $diretorio!</div>
                    ";
                }
            }
        }
        else{
            // Usa a função "header()" para redirecionar o usuário para o formUsuario.php
            header("location:formUsuario.php");
        }

        // Função para filtrar entrada de dados
        function filtrar_entrada($dado){
            $dado = trim($dado); // Remove espaços desnecessários
            $dado = stripslashes($dado); // Remove barras invertidas
            $dado = htmlspecialchars($dado); // Converte caracteres especiais em entidades HTML 

            // Retorna o dado após filtrado
            return $dado;
        }

    ?>

<?php /*include "footer.php"*/ ?>