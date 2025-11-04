<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: entrada.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $atividade_id = $_POST['atividade_id'];
    $comentario = $_POST['comentario'];
    $usuario_id = $_SESSION['usuario_id'];

    $stmt = $pdo->prepare("INSERT INTO participacoes (atividade_id, usuario_id, comentario) VALUES (?, ?, ?)");
    $stmt->execute([$atividade_id, $usuario_id, $comentario]);
    
    header("Location: participa_atividade.php?id=" . $atividade_id);
    exit();
}
?>