<?php
include "cons.php";
require_once "DLL.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_POST["remover"]) && isset($_SESSION["usuario_id"])) {
    $consulta = "DELETE FROM carrinho WHERE Id = '" . (int)$_POST["remover"] . "' AND usuario_id = '" . $_SESSION["usuario_id"] . "'";
    banco($server, $user, $password, $db, $consulta);
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CARRINHO - NEXUS GAMES</title>
    <link rel="stylesheet" href="styles/style.css">

</head>
<body>
    <!-- Banner -->
    <header></header>

    <!-- Navbar -->
    <nav>
        <ul class="navbar">
            <li><a href="index.php" class="botao">INÍCIO</a></li>

            <?php
            if (isset($_SESSION["login"])) {
                echo "<li><span> " . htmlspecialchars($_SESSION["login"]) . "</span></li>";
                echo "<li><a href='sair.php' class='botao1'>SAIR</a></li>";
            } else {
                echo "<li><a href='login.php' class='botao'>LOGIN</a></li>";
            }
            ?>

        </ul>
    </nav>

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

            if ($resultado->num_rows > 0) {
                while ($item = $resultado->fetch_assoc()) {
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

    <!-- Rodapé -->
    <footer>
        <p class="copyright">
            © 2026 NEXUS GAMES - Todos os direitos reservados.
        </p>
    </footer>

</body>
</html>
