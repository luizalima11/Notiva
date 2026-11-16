<?php
require_once __DIR__ . '/../banco_dados/conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../paginas/cadastro.php');
    exit;
}

$nome = trim($_POST['nome'] ?? '');
$email = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';

if ($nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $senha === '') {
    header('Location: ../paginas/cadastro.php?erro=1');
    exit;
}

$senhaHash = password_hash($senha, PASSWORD_DEFAULT);

try {
    $sql = $pdo->prepare("INSERT INTO usuario (nome, email, senha) VALUES (?, ?, ?)");
    $sql->execute([$nome, $email, $senhaHash]);
    header('Location: ../paginas/login.php');
    exit;
} catch (PDOException $e) {
    header('Location: ../paginas/cadastro.php?erro=1');
    exit;
}
