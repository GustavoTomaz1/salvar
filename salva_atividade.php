<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: entrada.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = $_POST['titulo'];
    $comentario = $_POST['comentario'];
    $usuario_id = $_SESSION['usuario_id'];

    $stmt = $pdo->prepare("INSERT INTO atividades (usuario_id, titulo, comentario) VALUES (?, ?, ?)");
    $stmt->execute([$usuario_id, $titulo, $comentario]);
    
    header("Location: atividades.php");
    exit();
}
?>