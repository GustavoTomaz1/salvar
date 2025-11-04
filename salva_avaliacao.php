<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: entrada.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $submissao_id = $_POST['submissao_id'];
    $aprovado = $_POST['aprovado'];
    $comentario = $_POST['comentario'];
    $usuario_id = $_SESSION['usuario_id'];

    $stmt = $pdo->prepare("INSERT INTO avaliacoes (submissao_id, usuario_id, aprovado, comentario) VALUES (?, ?, ?, ?)");
    $stmt->execute([$submissao_id, $usuario_id, $aprovado, $comentario]);
    
    header("Location: submissoes.php");
    exit();
}
?>