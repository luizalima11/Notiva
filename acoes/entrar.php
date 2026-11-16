<?php
session_start();
require_once __DIR__ . '/../banco_dados/conexao.php';

$email = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';

$sql = $pdo->prepare("SELECT id, nome, senha FROM usuario WHERE email = ?");
$sql->execute([$email]);
$usuario = $sql->fetch();

if ($usuario && password_verify($senha, $usuario['senha'])) {
    session_regenerate_id(true);
    $_SESSION['usuario_id'] = $usuario['id'];
    $_SESSION['usuario_nome'] = $usuario['nome'];
    header('Location: ../paginas/perfil.php');
    exit;
}

header('Location: ../paginas/login.php?erro=1');
exit;
