<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["protocolo"])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compra Concluída - Nexus Games</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <header>
        <a href="index.php"><img src="img/ícones/Logo Nexus.png" width="120px" alt="Logo"></a>
        <h1><a href="index.php" style="color:inherit; text-decoration:none;">Nexus Games</a></h1>
        <nav>
            <ul>
                <li><a href="index.php">Início</a></li>
                <?php if (isset($_SESSION["login"])): ?>
                    <li><span>Olá, <?php echo htmlspecialchars($_SESSION["login"]); ?></span></li>
                    <li><a href="sair.php">Sair</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                <?php endif; ?>
                <li><a href="carrinho.php">Carrinho 🛒</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="form-container" style="margin: 50px auto; text-align: center; max-width: 500px; padding: 30px; border-radius: 10px; background-color: #1a1a24; border: 2px solid #7c3aed;">
            <h2 style="color: #a855f7; font-size: 2em; margin-bottom: 15px;">Compra Confirmada!</h2>
            <p style="color: #e0e0e0; font-size: 1.1em; margin-bottom: 20px;">Parabéns! Sua compra foi realizada com sucesso e seus jogos já estão disponíveis.</p>
            
            <div class="resumo" style="background-color: #0d0d12; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <p style="font-size: 1.2em;"><strong>Protocolo:</strong> #<?php echo htmlspecialchars($_SESSION["protocolo"]); ?></p>
            </div>

            <?php
            if (isset($_SESSION["email_compra"])) {
                if ($_SESSION["email_compra"]) {
                    echo "<p style='color: #c0c0c0;'>Enviamos o comprovante para <strong>" . htmlspecialchars($_SESSION["email_compra_destino"]) . "</strong>.</p>";
                } else {
                    echo "<p style='color: #ffb4b4;'>Não foi possível enviar o comprovante por e-mail agora. Guarde o número do protocolo.</p>";
                }
            }
            ?>

            <a href="index.php" class="botao botao-grande" style="margin-top: 20px;">Voltar para a Vitrine</a>
        </div>
    </main>

    <footer>
        <p class="copyright">© 2026 NEXUS GAMES - Todos os direitos reservados.</p>
    </footer>
</body>
</html>
