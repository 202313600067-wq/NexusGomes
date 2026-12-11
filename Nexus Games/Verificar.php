<?php
include "cons.php";
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$titulo = "";
$mensagem = "";
$ok = false;

$token = $_GET['token'] ?? '';

if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
    $titulo = "Link inválido";
    $mensagem = "Esse link de confirmação não é válido ou já foi utilizado.";
} else {
    $hash = hash('sha256', $token);

    $conn = new mysqli($server, $user, $password, $db);
    $conn->set_charset("utf8mb4");

    $stmt = $conn->prepare("SELECT Id, token_expira > NOW() AS valido FROM usuarios
                            WHERE token_verificacao = ? AND email_verificado = 0");
    $stmt->bind_param("s", $hash);
    $stmt->execute();
    $linha = $stmt->get_result()->fetch_assoc();

    if (!$linha) {
        $titulo = "Link inválido";
        $mensagem = "Esse link de confirmação não é válido ou já foi utilizado.";
    } elseif (!$linha['valido']) {
        $titulo = "Link expirado";
        $mensagem = "O link venceu. Peça um novo e-mail de confirmação.";
    } else {
        $stmt = $conn->prepare("UPDATE usuarios
                                SET email_verificado = 1, token_verificacao = NULL, token_expira = NULL
                                WHERE Id = ?");
        $stmt->bind_param("i", $linha['Id']);
        $stmt->execute();

        unset($_SESSION["email_pendente"], $_SESSION["email_enviado"]);
        $ok = true;
        $titulo = "E-mail confirmado!";
        $mensagem = "Sua conta está ativa. Agora é só fazer login.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VERIFICAR E-MAIL - NEXUS GAMES</title>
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
        <h2><?php echo htmlspecialchars($titulo); ?></h2>
        <p><?php echo htmlspecialchars($mensagem); ?></p>

        <?php if ($ok) { ?>
            <a href="login.php" class="botao-cadastro">Fazer login</a>
        <?php } else { ?>
            <a href="reenviar.php" class="botao-cadastro">Reenviar e-mail de confirmação</a>
        <?php } ?>
    </div>

    <!-- Rodapé -->
    <footer>
        <p class="copyright">
            © 2026 NEXUS GAMES - Todos os direitos reservados.
        </p>
    </footer>

</body>
</html>
