<?php
session_start();
require_once __DIR__ . '/../banco_dados/conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../paginas/login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

$publicacaoId = filter_input(INPUT_POST, 'publicacao_id', FILTER_VALIDATE_INT);
$conteudo = trim($_POST['conteudo'] ?? '');

if (!$publicacaoId || $publicacaoId < 1 || $conteudo === '' || strlen($conteudo) > 20000) {
    if ($publicacaoId && $publicacaoId > 0) {
        header('Location: ../paginas/publicacao.php?id=' . $publicacaoId);
    } else {
        header('Location: ../index.php');
    }
    exit;
}

$sqlPublicacao = $pdo->prepare('SELECT id FROM publicacao WHERE id = ?');
$sqlPublicacao->execute([$publicacaoId]);

if (!$sqlPublicacao->fetch()) {
    header('Location: ../index.php');
    exit;
}

$sql = $pdo->prepare('INSERT INTO comentario (usuario_id, publicacao_id, conteudo) VALUES (?, ?, ?)');
$sql->execute([(int) $_SESSION['usuario_id'], $publicacaoId, $conteudo]);

header('Location: ../paginas/publicacao.php?id=' . $publicacaoId . '#comentarios');
exit;
