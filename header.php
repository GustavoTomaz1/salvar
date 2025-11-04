<?php
session_start();
include 'conexao.php'; 
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clube de Escrita</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; }
        nav { background: #f4f4f4; padding: 1rem; border-bottom: 1px solid #ccc; }
        nav ul { list-style: none; margin: 0; padding: 0; display: flex; justify-content: space-between; align-items: center; }
        nav ul li { display: inline; }
        nav ul li a { text-decoration: none; color: #333; padding: 0.5rem; }
        .user-info { float: right; }
        .container { padding: 1rem; }
    </style>
</head>
<body>
<nav>
    <ul>
        <div>
            <li><a href="submissoes.php">Submissões</a></li>
            <li><a href="atividades.php">Atividades</a></li>
            <li><a href="envia_submissao.php">Enviar Texto</a></li>
            <li><a href="envia_atividade.php">Criar Atividade</a></li>
            <li><a href="minhas_submissoes.php">Minhas Submissões</a></li>
            <li><a href="minhas_atividades.php">Minhas Atividades</a></li>
        </div>
        <div class="user-info">
            <?php if (isset($_SESSION['usuario_id'])): ?>
                <span>Olá, <?php echo htmlspecialchars($_SESSION['usuario_nome']); ?></span>
                <a href="logout.php">Sair</a>
            <?php else: ?>
                <a href="entrada.php">Entrar</a>
                <a href="cadastro_usuario.php">Cadastrar</a>
            <?php endif; ?>
        </div>
    </ul>
</nav>
<div class="container">