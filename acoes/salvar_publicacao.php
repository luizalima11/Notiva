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

$titulo = trim($_POST['titulo'] ?? '');
$conteudo = trim($_POST['conteudo'] ?? '');
$status = ($_POST['status'] ?? '') === 'rascunho' ? 'rascunho' : 'publicado';

if ($titulo === '' || mb_strlen($titulo) > 150 || $conteudo === '' || mb_strlen($conteudo) > 20000) {
    header('Location: ../paginas/nova_publicacao.php?erro=1');
    exit;
}

$sql = $pdo->prepare("
    INSERT INTO publicacao (usuario_id, titulo, conteudo, status, publicado_em)
    VALUES (?, ?, ?, ?, " . ($status === 'publicado' ? 'NOW()' : 'NULL') . ")
");
$sql->execute([(int) $_SESSION['usuario_id'], $titulo, $conteudo, $status]);

header('Location: ../paginas/publicacao.php?id=' . (int) $pdo->lastInsertId());
exit;
