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
$usuarioId = (int) $_SESSION['usuario_id'];

if (!$publicacaoId || $publicacaoId < 1) {
    header('Location: ../index.php');
    exit;
}

$verificarPublicacao = $pdo->prepare('SELECT id FROM publicacao WHERE id = ?');
$verificarPublicacao->execute([$publicacaoId]);

if (!$verificarPublicacao->fetch()) {
    header('Location: ../index.php');
    exit;
}

$verificarFavorito = $pdo->prepare('SELECT id FROM favorito WHERE usuario_id = ? AND publicacao_id = ?');
$verificarFavorito->execute([$usuarioId, $publicacaoId]);

if ($verificarFavorito->fetch()) {
    $sql = $pdo->prepare('DELETE FROM favorito WHERE usuario_id = ? AND publicacao_id = ?');
    $sql->execute([$usuarioId, $publicacaoId]);
} else {
    $sql = $pdo->prepare('INSERT INTO favorito (usuario_id, publicacao_id) VALUES (?, ?)');
    $sql->execute([$usuarioId, $publicacaoId]);
}

header('Location: ../paginas/publicacao.php?id=' . $publicacaoId);
exit;
