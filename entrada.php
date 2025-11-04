<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

</head>
<body>
    <form action="busca_usuario.php" method="POST">
        <h2>Login</h2>
        <div>
            <label for="login">Usuário ou E-mail:</label>
            <input type="text" id="login" name="login" required>
        </div>
        <div>
            <label for="senha">Senha:</label>
            <input type="password" id="senha" name="senha" required>
        </div>
        <button type="submit">Entrar</button>
        <p>Não tem conta? <a href="cadastro_usuario.php">Cadastre-se</a></p>
    </form>
</body>
</html>