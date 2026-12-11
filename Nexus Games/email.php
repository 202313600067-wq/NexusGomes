<?php
// use PHPMailer\PHPMailer\PHPMailer;
// use PHPMailer\PHPMailer\Exception;
// require_once __DIR__ . '/vendor/autoload.php';

// use PHPMailer\PHPMailer\PHPMailer;
// use PHPMailer\PHPMailer\Exception;

// require_once __DIR__ . '/vendor/autoload.php';

function configurar_mailer() {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        
        $mail->Username   = 'seuemail@gmail.com'; 
        $mail->Password   = 'sua_senha_de_app_aqui';   
        
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom('seuemail@gmail.com', 'Nexus Games');
        
        return $mail;
    } catch (exception $e) {
        return null;
    }
}

function enviar_email_verificacao($destino, $nome, $token) {
    return true; 
    
    $mail = configurar_mailer();
    if (!$mail) return false;

    try {
        $mail->addAddress($destino, $nome);
        $mail->isHTML(true);
        $mail->Subject = 'Confirme seu e-mail - Nexus Games';
        
        $protocolo = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
        $host = $_SERVER['HTTP_HOST'];
        $pasta = dirname($_SERVER['PHP_SELF']); 
        
        $link = $protocolo . "://" . $host . $pasta . "/confirmar.php?token=" . $token;

        $mail->Body = "
            <div style='font-family: Arial, sans-serif; color: #333;'>
                <h2>Ola, $nome!</h2>
                <p>Obrigado por se cadastrar na <strong>Nexus Games</strong> 🎮.</p>
                <p>Para ativar sua conta, clique no botao abaixo:</p>
                <p>
                    <a href='$link' style='background-color: #7c3aed; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block;'>
                        Confirmar meu e-mail
                    </a>
                </p>
                <p>Se o botao nao funcionar, copie e cole este link no navegador:</p>
                <p><a href='$link'>$link</a></p>
                <br>
                <p>O link expira em 24 horas.</p>
            </div>
        ";
        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}

function enviar_email_compra($email_destino, $nome, $protocolo, $itens, $pagamento, $total) {
    // ⚠️ PARA TESTAR A COMPRA, DEIXE ESSA LINHA. QUANDO FOR USAR O E-MAIL, APAGUE ELA.
    return true;

    $mail = configurar_mailer();
    if (!$mail) return false;

    try {
        $mail->addAddress($email_destino, $nome);
        $mail->isHTML(true);
        $mail->Subject = "Recibo da sua compra - Pedido #$protocolo";

        $lista_itens = "";
        foreach ($itens as $item) {
            $subtotal = $item["preco"] * $item["quantidade"];
            $lista_itens .= "<li>" . $item["nome"] . " (x" . $item["quantidade"] . ") - R$ " . number_format($subtotal, 2, ',', '.') . "</li>";
        }

        $mail->Body = "
            <div style='font-family: Arial, sans-serif; color: #333;'>
                <h2>Obrigado pela sua compra, $nome!</h2>
                <p>Seu pedido na Nexus Games foi confirmado com sucesso.</p>
                <p><strong>Protocolo:</strong> #$protocolo</p>
                <p><strong>Forma de Pagamento:</strong> $pagamento</p>
                <h3>Itens do Pedido:</h3>
                <ul>$lista_itens</ul>
                <h3 style='color: #7c3aed;'>Total: R$ " . number_format($total, 2, ',', '.') . "</h3>
                <p>Bom jogo!</p>
            </div>
        ";
        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}
?>
