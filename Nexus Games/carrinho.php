<?php
include "cons.php";
require_once "DLL.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_POST["remover"]) && isset($_SESSION["usuario_id"])) {
    $consulta = "DELETE FROM carrinho WHERE Id = '" . (int)$_POST["remover"] . "' AND usuario_id = '" . $_SESSION["usuario_id"] . "'";
    banco($server, $user, $password, $db, $consulta);
    header("Location: carrinho.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrinho - Nexus Games</title>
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
                    <?php if ($_SESSION["login"] == "admin"): ?>
                        <li><a href="admin.php" style="color: #e50914; font-weight: bold;">Admin</a></li>
                    <?php endif; ?>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                <?php endif; ?>
                <li><a href="carrinho.php">Carrinho 🛒</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="carrinho-box">
            <h1>Carrinho</h1>
            <?php
            $total = 0;

            if (isset($_SESSION["usuario_id"])) {
                $consulta = "SELECT c.Id, c.quantidade, p.nome, p.preco
                            FROM carrinho c
                            INNER JOIN produtos p ON c.produto_id = p.Id
                            WHERE c.usuario_id = '" . $_SESSION["usuario_id"] . "'";
                $resultado = banco($server, $user, $password, $db, $consulta);

                if (count($resultado) > 0) {
                    foreach ($resultado as $item) {
                        echo "<div class='item-carrinho'>";
                        echo "<div class='item-info'>";
                        echo "<strong>" . htmlspecialchars($item["nome"]) . "</strong>";
                        echo "<span class='qtd'>Quantidade: " . (int)$item["quantidade"] . "</span>";
                        echo "</div>";
                        echo "<span class='item-preco'>R$ " . number_format($item["preco"], 2, ',', '.') . "</span>";
                        echo "<form method='post'>";
                        echo "<input type='hidden' name='remover' value='" . (int)$item["Id"] . "'>";
                        echo "<button class='botao botao-fantasma' type='submit'>Remover</button>";
                        echo "</form>";
                        echo "</div>";
                        $total += $item["preco"] * $item["quantidade"];
                    }
                    echo "<div class='total-linha'><span>Total</span><span>R$ " . number_format($total, 2, ',', '.') . "</span></div>";
                } else {
                    echo "<p class='vazio'>Seu carrinho está vazio.</p>";
                }
            } else {
                echo "<p class='vazio'>Faça login para ver seu carrinho.</p>";
            }
            ?>
            <a href="confirmar.php" class="botao botao-grande">Finalizar Compra</a>
        </div>
    </main>

    <footer>
        <p class="copyright">© 2026 NEXUS GAMES - Todos os direitos reservados.</p>
    </footer>
</body>
</html>
