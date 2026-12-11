<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$email = $_SESSION["email_pendente"] ?? "seu e-mail";
$enviado = $_SESSION["email_enviado"] ?? false;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Confirme seu e-mail - Nexus Games</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body class="login-page">
    <div class="login-container" style="text-align: center;">
        <h1 class="login-title">Confirme seu e-mail</h1>
        
        <?php if ($enviado): ?>
            <p>Enviamos um link de confirmação para <strong><?php echo htmlspecialchars($email); ?></strong>.</p>
            <p>Abra a mensagem (olhe também o spam) e clique no link para ativar sua conta.</p>
        <?php else: ?>
            <p class="msg-erro" style="color: #ffb4b4;">Seu cadastro foi criado, mas o envio de e-mail está desativado para testes.</p>
            <p>Prossiga para o login (lembre-se de ativar a conta no banco de dados).</p>
        <?php endif; ?>

        <a href="login.php" class="login-btn" style="display: block; margin-top: 20px;">Ir para o login</a>
    </div>
</body>
</html>
