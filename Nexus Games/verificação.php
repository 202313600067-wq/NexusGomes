<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/PHPMailer/src/Exception.php';
require_once __DIR__ . '/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/src/SMTP.php';

function carregar_config_smtp() {
    $arquivo = 'C:/xampp/config/smtp.php'; 
    if (is_file($arquivo)) {
        return require $arquivo;
    }
    return null;
}

function enviar_email_verificacao($destino, $nome, $token) {
    $config = carregar_config_smtp();
    if (!$config) {
        error_log('NEXUS GAMES: arquivo smtp.php não encontrado.');
        return false;
    }

    $base = rtrim($config['url_base'] ?? 'http://localhost/seu_projeto', '/');
    $link = $base . '/confirmar.php?token=' . urlencode($token);
    $nomeHtml = htmlspecialchars($nome, ENT_QUOTES, 'UTF-8');

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = $config['usuario'];
        $mail->Password   = $config['senha'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom($config['usuario'], 'Nexus Games');
        $mail->addAddress($destino, $nome);

        $mail->isHTML(true);
        $mail->Subject = 'Confirme seu e-mail - Nexus Games';
        $mail->Body    = "<p>Olá, <b>$nomeHtml</b>!</p>"
                       . "<p>Para ativar sua conta na Nexus Games, confirme que este e-mail é seu clicando no botão abaixo:</p>"
                       . "<p><a href='$link' style='background:#e50914;color:#fff;padding:10px 18px;text-decoration:none;border-radius:4px'>Confirmar meu e-mail</a></p>"
                       . "<p>Ou copie e cole este endereço no navegador:<br>$link</p>"
                       . "<p>O link vale por 24 horas. Se você não fez esse cadastro, ignore esta mensagem.</p>";
        $mail->AltBody = "Olá, $nome! Para ativar sua conta na Nexus Games, acesse: $link (válido por 24 horas). "
                       . "Se você não fez esse cadastro, ignore esta mensagem.";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log('NEXUS GAMES - erro PHPMailer: ' . $mail->ErrorInfo);
        return false;
    }
}

function enviar_email_compra($destino, $nome, $protocolo, $itens, $pagamento, $total) {
    $config = carregar_config_smtp();
    if (!$config) {
        error_log('NEXUS GAMES: arquivo smtp.php não encontrado.');
        return false;
    }

    date_default_timezone_set('America/Bahia');
    $dataHora = date('d/m/Y \à\s H:i');
    $nomeHtml = htmlspecialchars($nome, ENT_QUOTES, 'UTF-8');
    $pagHtml  = htmlspecialchars($pagamento, ENT_QUOTES, 'UTF-8');
    $totalFmt = 'R$ ' . number_format($total, 2, ',', '.');

    $linhasHtml  = '';
    $linhasTexto = '';
    foreach ($itens as $i) {
        $sub = $i['preco'] * $i['quantidade'];
        $linhasHtml .= '<tr>'
            . '<td style="padding:6px 10px;border-bottom:1px solid #ddd">' . htmlspecialchars($i['nome'], ENT_QUOTES, 'UTF-8') . '</td>'
            . '<td style="padding:6px 10px;border-bottom:1px solid #ddd;text-align:center">' . (int)$i['quantidade'] . '</td>'
            . '<td style="padding:6px 10px;border-bottom:1px solid #ddd;text-align:right">R$ ' . number_format($i['preco'], 2, ',', '.') . '</td>'
            . '<td style="padding:6px 10px;border-bottom:1px solid #ddd;text-align:right">R$ ' . number_format($sub, 2, ',', '.') . '</td>'
            . '</tr>';
        $linhasTexto .= '- ' . $i['nome'] . ' (x' . (int)$i['quantidade'] . ') - R$ ' . number_format($sub, 2, ',', '.') . "\n";
    }

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = $config['usuario'];
        $mail->Password   = $config['senha'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom($config['usuario'], 'Nexus Games');
        $mail->addAddress($destino, $nome);

        $mail->isHTML(true);
        $mail->Subject = "Sua compra na Nexus Games - Protocolo #$protocolo";
        $mail->Body    = "<p>Olá, <b>$nomeHtml</b>!</p>"
                       . "<p>Sua compra foi confirmada. Confira os detalhes:</p>"
                       . "<p><b>Protocolo:</b> #$protocolo<br><b>Data:</b> $dataHora<br><b>Pagamento:</b> $pagHtml</p>"
                       . "<table style='border-collapse:collapse;width:100%;max-width:560px'>"
                       . "<tr style='background:#f0f0f0'>"
                       . "<th style='padding:6px 10px;text-align:left'>Jogo</th>"
                       . "<th style='padding:6px 10px'>Qtd</th>"
                       . "<th style='padding:6px 10px;text-align:right'>Preço</th>"
                       . "<th style='padding:6px 10px;text-align:right'>Subtotal</th></tr>"
                       . $linhasHtml
                       . "</table>"
                       . "<p style='font-size:18px'><b>Total: $totalFmt</b></p>"
                       . "<p>Guarde o número do protocolo como comprovante. Obrigado por escolher a Nexus Games!</p>";
        $mail->AltBody = "Olá, $nome!\n\nSua compra foi confirmada.\n"
                       . "Protocolo: #$protocolo\nData: $dataHora\nPagamento: $pagamento\n\n"
                       . $linhasTexto . "\nTotal: $totalFmt\n\n"
                       . "Guarde o número do protocolo como comprovante. Obrigado por escolher a Nexus Games!";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log('NEXUS GAMES - erro PHPMailer (compra): ' . $mail->ErrorInfo);
        return false;
    }
}
