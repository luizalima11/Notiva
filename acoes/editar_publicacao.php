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
$usuarioId = (int) $_SESSION['usuario_id'];
$titulo = trim($_POST['titulo'] ?? '');
$conteudo = trim($_POST['conteudo'] ?? '');
$status = ($_POST['status'] ?? '') === 'rascunho' ? 'rascunho' : 'publicado';

if (!$id || $id < 1) {
    header('Location: ../index.php');
    exit;
}

if ($titulo === '' || mb_strlen($titulo) > 150 || $conteudo === '' || mb_strlen($conteudo) > 20000) {
    header('Location: ../paginas/nova_publicacao.php?id=' . $id . '&erro=1');
    exit;
}

// Só o autor pode editar; publicado_em é definido na primeira vez que vira "publicado"
$sql = $pdo->prepare("
    UPDATE publicacao
    SET titulo = ?, conteudo = ?, status = ?,
        publicado_em = CASE
            WHEN ? = 'publicado' AND publicado_em IS NULL THEN NOW()
            WHEN ? = 'rascunho' THEN NULL
            ELSE publicado_em
        END
    WHERE id = ? AND usuario_id = ?
");
$sql->execute([$titulo, $conteudo, $status, $status, $status, $id, $usuarioId]);

header('Location: ../paginas/publicacao.php?id=' . $id);
exit;
