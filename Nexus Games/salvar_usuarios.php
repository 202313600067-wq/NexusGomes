<?php
include "cons.php";
require_once "DLL.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: cadastro.html");
    exit();
}

$nome  = trim($_POST["nome"] ?? "");
$email = strtolower(trim($_POST["email"] ?? ""));
$cpf   = trim($_POST["cpf"] ?? "");
$cep   = preg_replace('/\D/', '', $_POST["cep"] ?? ""); 
$conta = trim($_POST["login_user"] ?? ""); 
$senha = $_POST["login_senha"] ?? "";

if (empty($nome) || empty($email) || empty($senha) || empty($cpf) || empty($cep) || empty($conta)) {
    die("❌ Preencha todos os campos.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("❌ E-mail inválido.");
}

if (strlen($senha) < 4) {
    die("❌ A senha deve ter pelo menos 4 caracteres.");
}

$cpfNumeros = preg_replace('/\D/', '', $cpf);
if (strlen($cpfNumeros) !== 11) {
    die("❌ CPF inválido.");
}

if (strlen($cep) != 8) {
    die("❌ O CEP deve ter 8 dígitos.");
}

$conexao = new mysqli($server, $user, $password, $db);
if ($conexao->connect_error) {
    die("Falha na conexão: " . $conexao->connect_error);
}
$conexao->set_charset("utf8mb4");

$check = $conexao->prepare("SELECT Id FROM usuarios WHERE email = ? OR cpf = ?");
$check->bind_param("ss", $email, $cpf);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    die("❌ Este e-mail ou CPF já está cadastrado.");
}
$check->close();

$checkConta = $conexao->prepare("SELECT Id FROM login_usuario WHERE conta = ?");
$checkConta->bind_param("s", $conta);
$checkConta->execute();
$checkConta->store_result();

if ($checkConta->num_rows > 0) {
    die("❌ Este nome de usuário já está em uso.");
}
$checkConta->close();

$senhaHash = md5($senha); 


$token = bin2hex(random_bytes(32));
$hash  = hash('sha256', $token);

$conexao->begin_transaction();

try {
    
    $stmt = $conexao->prepare("INSERT INTO usuarios 
        (nome, cpf, cep, email, email_verificado, token_verificacao, token_expira, ultimo_envio) 
        VALUES (?, ?, ?, ?, 0, ?, DATE_ADD(NOW(), INTERVAL 24 HOUR), NOW())");
    $stmt->bind_param("sssss", $nome, $cpf, $cep, $email, $hash);
    $stmt->execute();
    
    $uid = $conexao->insert_id;

    $stmtLogin = $conexao->prepare("INSERT INTO login_usuario (usuario_id, conta, senha) VALUES (?, ?, ?)");
    $stmtLogin->bind_param("iss", $uid, $conta, $senhaHash);
    $stmtLogin->execute();

    $conexao->commit();

    require_once "email.php";
    $_SESSION["email_pendente"] = $email;
    $_SESSION["email_enviado"] = enviar_email_verificacao($email, $nome, $token);

    header("Location: aguardando.php");
    exit();

} catch (Exception $e) {
    $conexao->rollback();
    echo "❌ Erro ao cadastrar: " . $e->getMessage();
}

$conexao->close();
?>
