<?php
include "cons.php";
require_once "DLL.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit();
}

$consulta = "SELECT c.quantidade, p.nome, p.preco
            FROM carrinho c
            INNER JOIN produtos p ON c.produto_id = p.Id
            WHERE c.usuario_id = '" . $_SESSION["usuario_id"] . "'";
$resultado = banco($server, $user, $password, $db, $consulta);

if (count($resultado) == 0) {
    header("Location: carrinho.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Confirmar Compra - Nexus Games</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <header>
        <a href="index.php"><img src="img/ícones/Logo Nexus.png" width="120px" alt="Logo"></a>
        <h1><a href="index.php" style="color:inherit; text-decoration:none;">Nexus Games</a></h1>
        <nav>
            <ul>
                <li><a href="index.php">Início</a></li>
                <li><span>Olá, <?php echo htmlspecialchars($_SESSION["login"]); ?></span></li>
                <li><a href="sair.php">Sair</a></li>
                <li><a href="carrinho.php">Carrinho 🛒</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="form-container" style="margin: 30px auto; max-width: 600px;">
            <h2 style="text-align:center; margin-bottom:20px;">Finalizar Compra</h2>

            <div class="resumo" style="background: #1a1a24; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
                <?php
                $total = 0;
                foreach ($resultado as $item) {
                    echo "<div class='resumo-item' style='display:flex; justify-content:space-between; margin-bottom:10px;'>";
                    echo "<span>" . htmlspecialchars($item["nome"]) . " (x" . $item["quantidade"] . ")</span>";
                    echo "<span>R$ " . number_format($item["preco"] * $item["quantidade"], 2, ',', '.') . "</span>";
                    echo "</div>";
                    $total += $item["preco"] * $item["quantidade"];
                }
                ?>
                <hr style="border-color: #333; margin: 10px 0;">
                <strong style="display:flex; justify-content:space-between; font-size:1.2em;">
                    <span>Total:</span>
                    <span>R$ <?php echo number_format($total, 2, ',', '.'); ?></span>
                </strong>
            </div>

            <form method="post" action="acao.php">
                <div class="campo" style="margin-bottom: 20px;">
                    <label style="display:block; margin-bottom: 8px;">Forma de Pagamento:</label>
                    <select name="pagamento" id="forma-pagamento" required onchange="mostrarCampos()" style="width: 100%; padding: 10px; border-radius: 5px; background: #1a1a24; color: #fff; border: 1px solid #7c3aed;">
                        <option value="Cartão de Crédito">Cartão de Crédito</option>
                        <option value="PIX">PIX</option>
                        <option value="Boleto">Boleto</option>
                    </select>
                </div>

                <div id="campos-cartao" style="background: #0d0d12; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                    <label style="display:block; margin-bottom: 5px; color: #c0c0c0;">Número do Cartão</label>
                    <input type="text" placeholder="0000 0000 0000 0000" maxlength="19" style="width: 100%; padding: 10px; margin-bottom: 10px; border-radius: 5px; background: #1a1a24; border: 1px solid #7c3aed; color: white;">

                    <label style="display:block; margin-bottom: 5px; color: #c0c0c0;">Validade</label>
                    <input type="text" placeholder="MM/AA" maxlength="5" style="width: 100%; padding: 10px; margin-bottom: 10px; border-radius: 5px; background: #1a1a24; border: 1px solid #7c3aed; color: white;">

                    <label style="display:block; margin-bottom: 5px; color: #c0c0c0;">CVV</label>
                    <input type="text" placeholder="123" maxlength="3" style="width: 100%; padding: 10px; border-radius: 5px; background: #1a1a24; border: 1px solid #7c3aed; color: white;">
                </div>

                <button type="submit" name="B7" class="login-btn" style="width: 100%;">
                    Concluir Compra
                </button>
            </form>
        </div>
    </main>

    <footer>
        <p class="copyright">© 2026 NEXUS GAMES - Todos os direitos reservados.</p>
    </footer>

    <script>
        function mostrarCampos() {
            var select = document.getElementById("forma-pagamento");
            var camposCartao = document.getElementById("campos-cartao");
            
            if (select.value === "Cartão de Crédito") {
                camposCartao.style.display = "block";
            } else {
                camposCartao.style.display = "none";
            }
        }
    </script>
</body>
</html>
