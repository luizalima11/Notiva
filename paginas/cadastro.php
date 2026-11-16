<?php
session_start();

if (isset($_SESSION['usuario_id'])) {
    header('Location: perfil.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro | Notiva</title>
    <link rel="stylesheet" href="../css/login.css">
</head>
<body>
    <main class="caixa-login">
        <a class="logo" href="../index.php">Notiva</a>
        <h1>Crie sua conta</h1>
        <?php if (isset($_GET['erro'])): ?>
            <p class="mensagem">Não foi possível realizar o cadastro. Verifique os dados ou se o e-mail já está cadastrado.</p>
        <?php endif; ?>
        <form action="../acoes/cadastrar_usuario.php" method="POST">
            <label for="nome">Nome</label>
            <input type="text" id="nome" name="nome" maxlength="100" required>

            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" maxlength="255" required>

            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" required>

            <button type="submit">Cadastrar</button>
        </form>
        <p>Já tem uma conta? <a href="login.php">Entrar</a></p>
    </main>
</body>
</html>
