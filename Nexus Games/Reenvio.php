<?php
include "cons.php";
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$mensagem = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensagem = "Informe um e-mail válido.";
    } else {
        $conn = new mysqli($server, $user, $password, $db);
        $conn->set_charset("utf8mb4");
      
        $stmt = $conn->prepare("SELECT Id, nome FROM usuarios
                                WHERE email = ? AND email_verificado = 0
                                AND (ultimo_envio IS NULL OR ultimo_envio < DATE_SUB(NOW(), INTERVAL 60 SECOND))");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $linha = $stmt->get_result()->fetch_assoc();

        if ($linha) {
            require_once "email.php";

            $token = bin2hex(random_bytes(32));
            $hash  = hash('sha256', $token);

            $stmt = $conn->prepare("UPDATE usuarios
                                    SET token_verificacao = ?, token_expira = DATE_ADD(NOW(), INTERVAL 24 HOUR), ultimo_envio = NOW()
                                    WHERE Id = ?");
            $stmt->bind_param("si", $hash, $linha['Id']);
            $stmt->execute();

            enviar_email_verificacao($email, $linha['nome'], $token);
        }

        $mensagem = "Se existir um cadastro pendente com esse e-mail, enviamos um novo link. Se acabou de pedir, aguarde 1 minuto antes de tentar de novo.";
    }
}

$email_sugerido = $_SESSION["email_pendente"] ?? '';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REENVIAR CONFIRMAÇÃO - NEXUS GAMES</title>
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
        <h2>Reenviar confirmação</h2>

        <?php
        if ($mensagem != "") {
            echo "<p>" . htmlspecialchars($mensagem) . "</p>";
        }
        ?>

        <form action="reenviar.php" method="post">
            <input type="email" name="email" placeholder="Seu e-mail" maxlength="150"
                   value="<?php echo htmlspecialchars($email_sugerido); ?>" required>

            <button class="botao" type="submit">Reenviar e-mail</button>
        </form>

        <a href="login.php" class="botao-cadastro">Voltar ao login</a>
    </div>

    <!-- Rodapé -->
    <footer>
        <p class="copyright">
            © 2026 NEXUS GAMES - Todos os direitos reservados.
        </p>
    </footer>

</body>
</html>
