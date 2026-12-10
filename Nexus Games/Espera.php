<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["email_pendente"])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION["email_pendente"];
$enviado = $_SESSION["email_enviado"] ?? false;
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CONFIRME SEU E-MAIL - NEXUS GAMES</title>
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>
    <!-- Banner -->
    <header></header>

    <!-- Navbar -->
    <nav>
        <ul class="navbar">
            <li><a href="index.php" class="botao">INÍCIO</a></li>
            <li class="empurra"><a href="carrinho.php" class="botao">CARRINHO</a></li>
        </ul>
    </nav>

    <div class="form-box">
        <h2>Confirme seu e-mail</h2>

        <?php if ($enviado) { ?>
            <p>Enviamos um link de confirmação para <strong><?php echo htmlspecialchars($email); ?></strong>.</p>
            <p>Abra a mensagem (olhe também o spam) e clique no link para ativar sua conta. O link vale por 24 horas.</p>
        <?php } else { ?>
            <p class="msg-erro">Seu cadastro foi criado, mas não conseguimos enviar o e-mail para <strong><?php echo htmlspecialchars($email); ?></strong>.</p>
            <p>Use o botão abaixo para tentar novamente.</p>
        <?php } ?>

        <a href="reenviar.php" class="botao-cadastro">Reenviar e-mail</a>
        <a href="login.php" class="botao-cadastro">Ir para o login</a>
    </div>

    <!-- Rodapé -->
    <footer>
        <p class="copyright">
            © 2026 NEXUS GAMES - Todos os direitos reservados.
        </p>
    </footer>
</body>
</html>
