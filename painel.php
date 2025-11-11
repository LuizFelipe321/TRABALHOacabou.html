<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title>Painel</title>
</head>
<body>
    <h2>Olá
    <?php
       session_start();
       if (!isset($_SESSION["usuario"])) {
        header("Location: login.html");
        exit;
    }else{
       echo htmlspecialchars($_SESSION['usuario_nome']);
       }
    ?>
    </h2>
    <p><a href="logout.php">Sair</a></p>
    <br>
    <p><a href="alterasenha.html">Alterar Senha</a></p>
    <br>
    <p><a href="cadastraproduto.php">Cadastra Produto</a></p>
    <br>
    <p><a href="atualizaprodutos.php">Atualizar Produtos</a></p>
    <br>
    <p><a href="cadastraimagem.php">Cadastra Imagens</a></p>
</body>
</html>