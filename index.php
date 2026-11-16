<?php
session_start();
require_once __DIR__ . '/banco_dados/conexao.php';

$usuarioLogado = isset($_SESSION['usuario_id']);
$usuarioId = $usuarioLogado ? (int) $_SESSION['usuario_id'] : 0;

$sql = $pdo->query("
    SELECT p.id, p.titulo, p.conteudo, p.usuario_id, p.criado_em, p.publicado_em,
           u.nome AS autor
    FROM publicacao p
    INNER JOIN usuario u ON u.id = p.usuario_id
    WHERE p.status = 'publicado'
    ORDER BY p.publicado_em DESC, p.id DESC
");
$publicacoes = $sql->fetchAll();

function escapar($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

function formatarData(?string $data): string
{
    return $data ? date('d/m/Y H:i', strtotime($data)) : '';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notiva | Início</title>
    <link rel="stylesheet" href="css/publicacao.css">
</head>
<body>
    <header class="cabecalho">
        <a class="logo" href="index.php">Notiva</a>
        <nav>
            <a href="index.php">Início</a>
            <?php if ($usuarioLogado): ?>
                <a href="paginas/nova_publicacao.php">Publicar</a>
                <a href="paginas/perfil.php">Meu perfil</a>
                <a href="paginas/perfil.php?sair=1">Sair</a>
            <?php else: ?>
                <a href="paginas/login.php">Entrar</a>
                <a href="paginas/cadastro.php">Cadastrar</a>
            <?php endif; ?>
        </nav>
    </header>

    <main class="conteudo">
        <section class="boas-vindas">
            <h1>Seu espaço para compartilhar ideias.</h1>
            <p>Descubra publicações e compartilhe o que pensa.</p>
            <a class="botao" href="<?= $usuarioLogado ? 'paginas/nova_publicacao.php' : 'paginas/login.php' ?>">
                Criar publicação
            </a>
        </section>

        <section class="feed">
            <h2>Publicações recentes</h2>

            <?php if (!$publicacoes): ?>
                <p class="sem-comentarios">Ainda não há publicações. Seja a primeira pessoa a publicar!</p>
            <?php endif; ?>

            <?php foreach ($publicacoes as $publicacao): ?>
                <article class="cartao-publicacao">
                    <div class="informacoes-autor">
                        <strong><?= escapar($publicacao['autor']) ?></strong>
                        <span><?= escapar(formatarData($publicacao['publicado_em'] ?: $publicacao['criado_em'])) ?></span>
                    </div>

                    <h3><?= escapar($publicacao['titulo']) ?></h3>
                    <p class="texto-publicacao">
                        <?= escapar(mb_strimwidth($publicacao['conteudo'], 0, 280, '…', 'UTF-8')) ?>
                    </p>

                    <div class="acoes-publicacao">
                        <a href="paginas/publicacao.php?id=<?= (int) $publicacao['id'] ?>">Ver publicação</a>
                        <?php if ($usuarioId === (int) $publicacao['usuario_id']): ?>
                            <a href="paginas/nova_publicacao.php?id=<?= (int) $publicacao['id'] ?>">Editar</a>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>
    </main>

    <footer class="rodape">
        <p>Notiva — Compartilhe suas ideias.</p>
    </footer>
</body>
</html>
