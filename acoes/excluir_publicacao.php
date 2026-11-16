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

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if ($id && $id > 0) {
    // Só o autor pode excluir (comentários, curtidas e favoritos caem em cascata)
    $sql = $pdo->prepare('DELETE FROM publicacao WHERE id = ? AND usuario_id = ?');
    $sql->execute([$id, (int) $_SESSION['usuario_id']]);
}

header('Location: ../index.php');
exit;
