<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "cons.php";
require_once "DLL.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

# Cadastrar (com verificação de e-mail)
if (isset($_POST['B1'])) {
    require_once "email.php";
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $nome  = trim($_POST['nome'] ?? '');
    $cpf   = trim($_POST['cpf'] ?? '');
    $cep   = trim($_POST['cep'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $conta = trim($_POST['login_user'] ?? '');
    $senha_hash = md5($_POST['login_senha'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
        $_SESSION["erro_cadastro"] = "Informe um e-mail válido.";
        header("Location: cadastro.php");
        exit();
    }

    $conn = new mysqli($server, $user, $password, $db);
    $conn->set_charset("utf8mb4");

    # CPF ou e-mail já cadastrados?
    $stmt = $conn->prepare("SELECT 1 FROM usuarios WHERE cpf = ? OR email = ? LIMIT 1");
    $stmt->bind_param("ss", $cpf, $email);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        $_SESSION["erro_cadastro"] = "CPF ou e-mail já cadastrado.";
        header("Location: cadastro.php");
        exit();
    }

    # Nome de usuário já existe?
    $stmt = $conn->prepare("SELECT 1 FROM login_usuario WHERE conta = ? LIMIT 1");
    $stmt->bind_param("s", $conta);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        $_SESSION["erro_cadastro"] = "Esse nome de usuário já está em uso.";
        header("Location: cadastro.php");
        exit();
    }

    # Token: o e-mail leva o token; o banco guarda só o hash dele
    $token = bin2hex(random_bytes(32));
    $hash  = hash('sha256', $token);

    $conn->begin_transaction();
    try {
        $stmt = $conn->prepare("INSERT INTO usuarios
            (nome, cpf, cep, email, email_verificado, token_verificacao, token_expira, ultimo_envio)
            VALUES (?, ?, ?, ?, 0, ?, DATE_ADD(NOW(), INTERVAL 24 HOUR), NOW())");
        $stmt->bind_param("sssss", $nome, $cpf, $cep, $email, $hash);
        $stmt->execute();
        $uid = $conn->insert_id;

        $stmt = $conn->prepare("INSERT INTO login_usuario (usuario_id, conta, senha) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $uid, $conta, $senha_hash);
        $stmt->execute();

        $conn->commit();
    } catch (mysqli_sql_exception $e) {
        $conn->rollback();
        // MUDANÇA AQUI: Vai mostrar o erro exato do banco de dados na tela
        die("<h3 style='color:red; font-family:Arial;'>ERRO NO BANCO DE DADOS:</h3><p style='font-family:Arial;'>" . $e->getMessage() . "</p>");
    }

    $_SESSION["email_pendente"] = $email;
    $_SESSION["email_enviado"]  = enviar_email_verificacao($email, $nome, $token);

    header("Location: aguardando.php");
    exit();
}

# Login (só entra quem confirmou o e-mail)
if (isset($_POST['B5'])) {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $conta_login = $_POST['login'] ?? '';
    $senha_hash  = md5($_POST['senha'] ?? '');

    $conn = new mysqli($server, $user, $password, $db);
    $conn->set_charset("utf8mb4");

    $stmt = $conn->prepare("SELECT l.conta, l.usuario_id, u.email_verificado
                            FROM login_usuario l
                            INNER JOIN usuarios u ON u.Id = l.usuario_id
                            WHERE l.conta = ? AND l.senha = ?");
    $stmt->bind_param("ss", $conta_login, $senha_hash);
    $stmt->execute();
    $linha = $stmt->get_result()->fetch_assoc();

    if ($linha) {
        if (!$linha['email_verificado']) {
            $_SESSION["erro"] = "Confirme seu e-mail antes de entrar. <a href='reenviar.php'>Reenviar e-mail de confirmação</a>";
            header("Location: login.php");
            exit();
        }

        $_SESSION["login"] = $linha['conta'];
        $_SESSION["usuario_id"] = $linha['usuario_id'];

        header("Location: index.php");
        exit();
    } else {
        $_SESSION["erro"] = "Usuário ou senha incorreto";
        header("Location: login.php");
        exit();
    }
}

# Salvar venda
if (isset($_POST['B7'])) {
    require_once "email.php";

    $total = 0;
    $compras = "";
    $itens = [];

    $consulta = "SELECT c.quantidade, p.nome, p.preco
                FROM carrinho c
                INNER JOIN produtos p ON c.produto_id = p.Id
                WHERE c.usuario_id = '" . $_SESSION["usuario_id"] . "'";
    $resultado = banco($server, $user, $password, $db, $consulta);

    if (count($resultado) == 0) {
        header("Location: carrinho.php");
        exit();
    }

    foreach ($resultado as $item) {
        $total += $item["preco"] * $item["quantidade"];
        $itens[] = $item;
        $compras .= $item["nome"] . " (x" . $item["quantidade"] . "), ";
    }

    $compras = rtrim($compras, ", ");

    $consulta = "INSERT INTO vendas 
    (usuario_id, compras, pagamento, total)
    VALUES (
        '" . $_SESSION["usuario_id"] . "',
        '$compras',
        '{$_POST['pagamento']}',
        '$total'
    )";

    banco($server, $user, $password, $db, $consulta);

    $consulta = "SELECT protocolo FROM vendas ORDER BY protocolo DESC LIMIT 1";
    $resultado = banco($server, $user, $password, $db, $consulta);
    $linha = $resultado[0];

    $_SESSION["protocolo"] = $linha["protocolo"];

    $_SESSION["email_compra"] = null;
    $conn = new mysqli($server, $user, $password, $db);
    $conn->set_charset("utf8mb4");
    $stmt = $conn->prepare("SELECT nome, email FROM usuarios WHERE Id = ?");
    $stmt->bind_param("i", $_SESSION["usuario_id"]);
    $stmt->execute();
    $cliente = $stmt->get_result()->fetch_assoc();
    $conn->close();

    if ($cliente && !empty($cliente["email"])) {
        $_SESSION["email_compra_destino"] = $cliente["email"];
        $_SESSION["email_compra"] = enviar_email_compra(
            $cliente["email"], $cliente["nome"], $linha["protocolo"], $itens, $_POST['pagamento'], $total
        );
    }

    $consulta = "DELETE FROM carrinho WHERE usuario_id = '" . $_SESSION["usuario_id"] . "'";
    banco($server, $user, $password, $db, $consulta);

    header("Location: sucesso.php");
    exit();
}

# Adicionar ao carrinho
if (isset($_POST['B8'])) {
    if (!isset($_SESSION["usuario_id"])) {
        header("Location: login.php");
        exit();
    }

    $produto_id = (int)$_POST['produto_id'];

    $consulta = "SELECT Id FROM carrinho WHERE usuario_id = '" . $_SESSION["usuario_id"] . "' AND produto_id = '$produto_id'";
    $resultado = banco($server, $user, $password, $db, $consulta);

    if (count($resultado) > 0) {
        $idCarrinho = $resultado[0]['Id'];
        $consulta = "UPDATE carrinho SET quantidade = quantidade + 1 WHERE Id = '$idCarrinho'";
    } else {
        $consulta = "INSERT INTO carrinho (Id, usuario_id, produto_id, quantidade) VALUES (NULL, '" . $_SESSION["usuario_id"] . "', '$produto_id', 1)";
    }
    banco($server, $user, $password, $db, $consulta);

    header("Location: index.php");
    exit();
}
?>
