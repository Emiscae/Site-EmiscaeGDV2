<?php include "header.php"; ?>

    <div class="cadastro" style="padding-bottom: 4vh;">
        <h2 style="padding-top: 10px;">Cadastro</h2>
        <form action="actionCadastrar.php" method="POST" class="was-validated" enctype="multipart/form-data">
            <label for="FOTO">Envie uma foto</label>
            <input type="file" id="FOTO" name="FOTO" accept="image/*" required style="width: 230px;">

            <label for="NOME">Defina o nome de usuário</label>
            <input type="text" id="NOME" name="NOME" placeholder="Digite o nome completo" required style="width: 230px;">

            <label for="DATANASCIMENTO">Data de nascimento</label>
            <input type="date" id="DATANASCIMENTO" name="DATANASCIMENTO" placeholder="dd/mm/aaaa" required style="width: 230px;">

            <label for="EMAIL">Digite seu email</label>
            <input type="email" id="EMAIL" name="EMAIL" placeholder="Ex. usuario@email.com" required style="width: 230px;">

            <label for="SENHA">Digite uma senha</label>
            <input type="password" id="SENHA" name="SENHA" minlength="8" maxlength="20" placeholder="********" required style="width: 230px;">
            <label for="CONFIRMARSENHA">Confirme a senha</label>
            <input type="password" id="CONFIRMARSENHA" name="CONFIRMARSENHA" minlength="8" maxlength="20" placeholder="********" required style="width: 230px;">

            <input type="submit" value="Cadastre-se" style="width: 230px;">

        </form>
    </div>
    <?php include "footer.php"; ?>