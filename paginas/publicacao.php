<?php
session_start();
require_once __DIR__ . '/../banco_dados/conexao.php';

$usuarioLogado = isset($_SESSION['usuario_id']);
$usuarioId = $usuarioLogado ? (int) $_SESSION['usuario_id'] : 0;
$publicacaoId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$publicacaoId || $publicacaoId < 1) {
    http_response_code(404);
    exit('Publicação não encontrada.');
}

$sqlPublicacao = $pdo->prepare("
    SELECT p.id, p.titulo, p.conteudo, p.status, p.criado_em, p.publicado_em,
           u.id AS autor_id, u.nome AS autor,
           (SELECT COUNT(*) FROM curtida c WHERE c.publicacao_id = p.id) AS total_curtidas,
           (SELECT COUNT(*) FROM comentario cm WHERE cm.publicacao_id = p.id) AS total_comentarios
    FROM publicacao p
    INNER JOIN usuario u ON u.id = p.usuario_id
    WHERE p.id = ?
");
$sqlPublicacao->execute([$publicacaoId]);
$publicacao = $sqlPublicacao->fetch();

if (!$publicacao || ($publicacao['status'] !== 'publicado' && (int) $publicacao['autor_id'] !== $usuarioId)) {
    http_response_code(404);
    exit('Publicação não encontrada.');
}

$ehAutor = $usuarioLogado && (int) $publicacao['autor_id'] === $usuarioId;

$curtiu = false;
$favoritou = false;

if ($usuarioLogado) {
    $sqlCurtida = $pdo->prepare('SELECT id FROM curtida WHERE usuario_id = ? AND publicacao_id = ?');
    $sqlCurtida->execute([$usuarioId, $publicacaoId]);
    $curtiu = (bool) $sqlCurtida->fetch();

    $sqlFavorito = $pdo->prepare('SELECT id FROM favorito WHERE usuario_id = ? AND publicacao_id = ?');
    $sqlFavorito->execute([$usuarioId, $publicacaoId]);
    $favoritou = (bool) $sqlFavorito->fetch();
}

$sqlComentarios = $pdo->prepare("
    SELECT c.id, c.conteudo, c.criado_em, u.nome AS autor, u.id AS autor_id
    FROM comentario c
    INNER JOIN usuario u ON u.id = c.usuario_id
    WHERE c.publicacao_id = ?
    ORDER BY c.criado_em ASC, c.id ASC
");
$sqlComentarios->execute([$publicacaoId]);
$comentarios = $sqlComentarios->fetchAll();

function escapar($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= escapar($publicacao['titulo']) ?> | Notiva</title>
    <link rel="stylesheet" href="../css/publicacao.css">
</head>
<body>
    <header class="cabecalho">
        <a class="logo" href="../index.php">Notiva</a>
        <nav>
            <a href="../index.php">Início</a>
            <?php if ($usuarioLogado): ?>
                <a href="nova_publicacao.php">Publicar</a>
                <a href="perfil.php">Meu perfil</a>
                <a href="perfil.php?sair=1">Sair</a>
            <?php else: ?>
                <a href="login.php">Entrar</a>
                <a href="cadastro.php">Cadastrar</a>
            <?php endif; ?>
        </nav>
    </header>

    <main class="conteudo pagina-detalhe">
        <a class="voltar" href="../index.php">&larr; Voltar para o início</a>

        <article class="cartao-publicacao detalhe-publicacao">
            <div class="informacoes-autor">
                <strong><?= escapar($publicacao['autor']) ?></strong>
                <span><?= escapar($publicacao['publicado_em'] ?: $publicacao['criado_em']) ?></span>
            </div>

            <h1><?= escapar($publicacao['titulo']) ?><?= $publicacao['status'] === 'rascunho' ? ' (rascunho)' : '' ?></h1>
            <p class="texto-publicacao"><?= nl2br(escapar($publicacao['conteudo'])) ?></p>

            <div class="acoes-interacao">
                <?php if ($usuarioLogado): ?>
                    <form action="../acoes/alternar_curtida.php" method="POST">
                        <input type="hidden" name="publicacao_id" value="<?= (int) $publicacao['id'] ?>">
                        <button class="botao-interacao <?= $curtiu ? 'ativo' : '' ?>" type="submit" aria-pressed="<?= $curtiu ? 'true' : 'false' ?>">
                            <?= $curtiu ? 'Descurtir' : 'Curtir' ?> (<?= (int) $publicacao['total_curtidas'] ?>)
                        </button>
                    </form>
                    <form action="../acoes/alternar_favorito.php" method="POST">
                        <input type="hidden" name="publicacao_id" value="<?= (int) $publicacao['id'] ?>">
                        <button class="botao-interacao <?= $favoritou ? 'ativo' : '' ?>" type="submit" aria-pressed="<?= $favoritou ? 'true' : 'false' ?>">
                            <?= $favoritou ? 'Remover dos favoritos' : 'Favoritar' ?>
                        </button>
                    </form>
                <?php else: ?>
                    <a class="botao-interacao" href="login.php">Entre para curtir</a>
                    <a class="botao-interacao" href="login.php">Entre para favoritar</a>
                <?php endif; ?>
                <?php if ($ehAutor): ?>
                    <a class="botao-interacao" href="nova_publicacao.php?id=<?= (int) $publicacao['id'] ?>">Editar</a>
                <?php endif; ?>
                <span class="contador-comentarios"><?= (int) $publicacao['total_comentarios'] ?> comentário(s)</span>
            </div>
        </article>

        <section class="area-comentarios" id="comentarios">
            <h2>Comentários</h2>

            <?php if ($usuarioLogado): ?>
                <form class="form-comentario" action="../acoes/salvar_comentario.php" method="POST">
                    <input type="hidden" name="publicacao_id" value="<?= (int) $publicacao['id'] ?>">
                    <label for="conteudo">Deixe seu comentário</label>
                    <textarea id="conteudo" name="conteudo" rows="4" maxlength="5000" placeholder="Escreva o que você pensa..." required></textarea>
                    <button class="botao" type="submit">Enviar comentário</button>
                </form>
            <?php else: ?>
                <p class="aviso-login"><a href="login.php">Entre na sua conta</a> para comentar nesta publicação.</p>
            <?php endif; ?>

            <div class="lista-comentarios">
                <?php if ($comentarios): ?>
                    <?php foreach ($comentarios as $comentario): ?>
                        <article class="comentario">
                            <div class="cabecalho-comentario">
                                <strong><?= escapar($comentario['autor']) ?></strong>
                                <time><?= escapar($comentario['criado_em']) ?></time>
                            </div>
                            <p><?= nl2br(escapar($comentario['conteudo'])) ?></p>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="sem-comentarios">Ainda não há comentários. Seja a primeira pessoa a comentar!</p>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <footer class="rodape">
        <p>Notiva — Compartilhe suas ideias.</p>
    </footer>
</body>
</html>
