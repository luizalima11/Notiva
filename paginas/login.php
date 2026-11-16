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
    <title>Login | Notiva</title>
    <link rel="stylesheet" href="../css/login.css">
</head>
<body>
    <main class="caixa-login">
        <a class="logo" href="../index.php">Notiva</a>
        <h1>Entrar</h1>
        <?php if (isset($_GET['erro'])): ?>
            <p class="mensagem">E-mail ou senha incorretos.</p>
        <?php endif; ?>
        <form action="../acoes/entrar.php" method="POST">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" required>

            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" required>

            <button type="submit">Entrar</button>
        </form>
        <p>Ainda não tem conta? <a href="cadastro.php">Cadastre-se</a></p>
    </main>
</body>
</html>
