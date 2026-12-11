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
    <title>COMPRA CONCLUÍDA - NEXUS GAMES</title>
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
        <div>
            <h2>Compra Confirmada!</h2>
            <p>Parabéns! Sua compra foi realizada com sucesso e seus jogos já estão disponíveis.</p>
            
            <div class="resumo">
                <p><strong>Protocolo:</strong> #<?php echo htmlspecialchars($_SESSION["protocolo"]); ?></p>
            </div>

            <?php
            if (isset($_SESSION["email_compra"])) {
                if ($_SESSION["email_compra"]) {
                    echo "<p>Enviamos o comprovante para <strong>" . htmlspecialchars($_SESSION["email_compra_destino"]) . "</strong>.</p>";
                } else {
                    echo "<p>Não foi possível enviar o comprovante por e-mail agora. Guarde o número do protocolo.</p>";
                }
            }
            ?>

            <a href="index.php" class="botao">Voltar para a Vitrine</a>
        </div>
    </div>

    <!-- Rodapé -->
    <footer>
        <p class="copyright">
            © 2026 NEXUS GAMES - Todos os direitos reservados.
        </p>
    </footer>

</body>
</html>
