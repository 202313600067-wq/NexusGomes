<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="icon" href="img/ícones/Logo Nexus.png" type="image/png">
    <title>Cadastro - Nexus Games</title>
</head>
<body class="login-page">

    <?php
    if (isset($_SESSION["erro_cadastro"])) {
        echo "<div style='background:red; color:white; padding:15px; text-align:center; font-size:18px; font-weight:bold; position:absolute; top:0; width:100%;'>ERRO: " . htmlspecialchars($_SESSION["erro_cadastro"]) . "</div>";
        unset($_SESSION["erro_cadastro"]);
    }
    ?>

    <div class="login-container">
        <a href="index.php">
            <img src="img/ícones/Logo Nexus.png" alt="Nexus Games" class="login-logo">
        </a>

        <h1 class="login-title">Criar conta</h1>
        <p class="login-subtitle">Cadastre-se na Nexus Games 🎮</p>

        <form id="cadastro-form" action="acao.php" method="POST">
            
            <label for="nome">Nome completo</label>
            <input type="text" id="nome" name="nome" placeholder="Seu nome completo" required>

            <label for="cpf">CPF</label>
            <input type="text" id="cpf" name="cpf" placeholder="000.000.000-00" maxlength="14" required>

            <label for="cep">CEP</label>
            <input type="text" id="cep" name="cep" placeholder="00000000" maxlength="8" required>

            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" placeholder="seu@email.com" required>

            <label for="login_user">Nome de usuário</label>
            <input type="text" id="login_user" name="login_user" placeholder="Escolha um nome de usuário" required>

            <label for="login_senha">Senha</label>
            <input type="password" id="login_senha" name="login_senha" placeholder="Crie uma senha" minlength="4" required>

            <button type="submit" name="B1" class="login-btn" style="margin-top:20px;">
                Criar conta
            </button>

        </form>

        <p class="login-footer">
            Já tem uma conta? <a href="login.php">Entrar</a>
        </p>

        <p class="login-voltar">
            <a href="index.php">← Voltar para a loja</a>
        </p>
    </div>
    
    <script src="js/scripts.js"></script>
</body>
</html>
