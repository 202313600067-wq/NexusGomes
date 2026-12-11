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
