<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: entrada.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['arquivo'])) {
    $titulo = $_POST['titulo'];
    $observacoes = $_POST['observacoes'];
    $usuario_id = $_SESSION['usuario_id'];

    $arquivo = $_FILES['arquivo'];
    $extensao = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));

    if ($extensao != 'pdf' && $extensao != 'txt') {
        die("Formato de arquivo inválido. Apenas PDF e TXT são permitidos.");
    }

    $diretorio = 'uploads/';
    if (!is_dir($diretorio)) {
        mkdir($diretorio, 0777, true);
    }
    $nome_arquivo = uniqid() . '.' . $extensao;
    $caminho_arquivo = $diretorio . $nome_arquivo;

    if (move_uploaded_file($arquivo['tmp_name'], $caminho_arquivo)) {
        $stmt = $pdo->prepare("INSERT INTO submissoes (usuario_id, titulo, observacoes, arquivo) VALUES (?, ?, ?, ?)");
        $stmt->execute([$usuario_id, $titulo, $observacoes, $caminho_arquivo]);
        
        header("Location: minhas_submissoes.php");
        exit();
    } else {
        die("Erro ao fazer upload do arquivo.");
    }
}
?>