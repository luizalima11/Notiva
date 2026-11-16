<?php
session_start();
require_once __DIR__ . '/../banco_dados/conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

$usuarioId = (int) $_SESSION['usuario_id'];
$publicacaoId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$publicacao = ['titulo' => '', 'conteudo' => '', 'status' => 'publicado'];

if ($publicacaoId) {
    $sql = $pdo->prepare('SELECT id, titulo, conteudo, status FROM publicacao WHERE id = ? AND usuario_id = ?');
    $sql->execute([$publicacaoId, $usuarioId]);
    $encontrada = $sql->fetch();

    if (!$encontrada) {
        http_response_code(404);
        exit('Publicação não encontrada ou sem permissão para editar.');
    }
    $publicacao = $encontrada;
}

$editando = (bool) $publicacaoId;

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
    <title><?= $editando ? 'Editar' : 'Nova' ?> publicação | Notiva</title>
    <link rel="stylesheet" href="../css/publicacao.css">
</head>
<body>
    <header class="cabecalho">
        <a class="logo" href="../index.php">Notiva</a>
        <nav>
            <a href="../index.php">Início</a>
            <a href="perfil.php">Meu perfil</a>
            <a href="perfil.php?sair=1">Sair</a>
        </nav>
    </header>

    <main class="conteudo pagina-detalhe">
        <a class="voltar" href="../index.php">&larr; Voltar para o início</a>

        <section class="area-comentarios">
            <h2><?= $editando ? 'Editar publicação' : 'Nova publicação' ?></h2>

            <?php if (isset($_GET['erro'])): ?>
                <p class="mensagem-erro">Preencha o título e o conteúdo corretamente.</p>
            <?php endif; ?>

            <form class="form-comentario"
                  action="../acoes/<?= $editando ? 'editar_publicacao.php' : 'salvar_publicacao.php' ?>"
                  method="POST">
                <?php if ($editando): ?>
                    <input type="hidden" name="id" value="<?= (int) $publicacao['id'] ?>">
                <?php endif; ?>

                <label for="titulo">Título</label>
                <input class="campo-texto" type="text" id="titulo" name="titulo" maxlength="150"
                       value="<?= escapar($publicacao['titulo']) ?>" required>

                <label for="conteudo">Conteúdo</label>
                <textarea id="conteudo" name="conteudo" rows="8" maxlength="20000" required><?= escapar($publicacao['conteudo']) ?></textarea>

                <label for="status">Status</label>
                <select class="campo-texto" id="status" name="status">
                    <option value="publicado" <?= $publicacao['status'] === 'publicado' ? 'selected' : '' ?>>Publicado</option>
                    <option value="rascunho" <?= $publicacao['status'] === 'rascunho' ? 'selected' : '' ?>>Rascunho</option>
                </select>

                <button class="botao" type="submit"><?= $editando ? 'Salvar alterações' : 'Publicar' ?></button>
            </form>

            <?php if ($editando): ?>
                <form action="../acoes/excluir_publicacao.php" method="POST"
                      onsubmit="return confirm('Excluir esta publicação? Essa ação não pode ser desfeita.');">
                    <input type="hidden" name="id" value="<?= (int) $publicacao['id'] ?>">
                    <button class="botao-interacao botao-perigo" type="submit">Excluir publicação</button>
                </form>
            <?php endif; ?>
        </section>
    </main>

    <footer class="rodape">
        <p>Notiva — Compartilhe suas ideias.</p>
    </footer>
</body>
</html>
