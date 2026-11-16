<?php
session_start();
require_once __DIR__ . '/../banco_dados/conexao.php';

if (isset($_GET['sair'])) {
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit;
}

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

$usuarioId = $_SESSION['usuario_id'];
$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($nome !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        try {
            $sql = $pdo->prepare("UPDATE usuario SET nome = ?, email = ? WHERE id = ?");
            $sql->execute([$nome, $email, $usuarioId]);
            $mensagem = 'Perfil atualizado com sucesso.';
        } catch (PDOException $e) {
            $mensagem = 'Não foi possível atualizar os dados. Verifique o e-mail informado.';
        }
    } else {
        $mensagem = 'Preencha os campos corretamente.';
    }
}

$sqlUsuario = $pdo->prepare("SELECT id, nome, email, criado_em FROM usuario WHERE id = ?");
$sqlUsuario->execute([$usuarioId]);
$usuario = $sqlUsuario->fetch();

if (!$usuario) {
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit;
}

$sqlFavoritos = $pdo->prepare("
    SELECT publicacao.id, publicacao.titulo, publicacao.conteudo, usuario.nome AS autor
    FROM favorito
    INNER JOIN publicacao ON favorito.publicacao_id = publicacao.id
    INNER JOIN usuario ON publicacao.usuario_id = usuario.id
    WHERE favorito.usuario_id = ?
    ORDER BY favorito.id DESC
");
$sqlFavoritos->execute([$usuarioId]);
$favoritos = $sqlFavoritos->fetchAll();

$sqlComentarios = $pdo->prepare("
    SELECT comentario.conteudo, comentario.criado_em, publicacao.id AS publicacao_id, publicacao.titulo
    FROM comentario
    INNER JOIN publicacao ON comentario.publicacao_id = publicacao.id
    WHERE comentario.usuario_id = ?
    ORDER BY comentario.criado_em DESC
");
$sqlComentarios->execute([$usuarioId]);
$comentarios = $sqlComentarios->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu perfil | Notiva</title>
    <link rel="stylesheet" href="../css/perfil.css">
</head>
<body>
    <header class="cabecalho">
        <a class="logo" href="../index.php">Notiva</a>
        <nav>
            <a href="../index.php">Início</a>
            <a href="perfil.php?sair=1">Sair</a>
        </nav>
    </header>

    <main class="conteudo">
        <section class="cartao">
            <h1>Meu perfil</h1>
            <p>Olá, <?= htmlspecialchars($usuario['nome']) ?>!</p>

            <?php if ($mensagem !== ''): ?>
                <p class="mensagem"><?= htmlspecialchars($mensagem) ?></p>
            <?php endif; ?>

            <form method="POST" action="perfil.php">
                <label for="nome">Nome</label>
                <input type="text" id="nome" name="nome" maxlength="100" value="<?= htmlspecialchars($usuario['nome']) ?>" required>

                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" maxlength="255" value="<?= htmlspecialchars($usuario['email']) ?>" required>

                <button type="submit">Salvar alterações</button>
            </form>
        </section>

        <section class="cartao">
            <h2>Publicações favoritas</h2>
            <?php if (count($favoritos) > 0): ?>
                <?php foreach ($favoritos as $favorito): ?>
                    <article class="item">
                        <h3><?= htmlspecialchars($favorito['titulo']) ?></h3>
                        <p><?= htmlspecialchars($favorito['conteudo']) ?></p>
                        <small>Por <?= htmlspecialchars($favorito['autor']) ?></small>
                        <a href="publicacao.php?id=<?= (int) $favorito['id'] ?>">Ver publicação</a>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Você ainda não tem publicações favoritas.</p>
            <?php endif; ?>
        </section>

        <section class="cartao">
            <h2>Meus comentários</h2>
            <?php if (count($comentarios) > 0): ?>
                <?php foreach ($comentarios as $comentario): ?>
                    <article class="item">
                        <p><?= nl2br(htmlspecialchars($comentario['conteudo'])) ?></p>
                        <small><?= htmlspecialchars($comentario['criado_em']) ?></small>
                        <a href="publicacao.php?id=<?= (int) $comentario['publicacao_id'] ?>">Ver publicação: <?= htmlspecialchars($comentario['titulo']) ?></a>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Você ainda não fez comentários.</p>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
