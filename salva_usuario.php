<?php
include 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome_completo = $_POST['nome_completo'];
    $usuario = $_POST['usuario'];
    $email = $_POST['email'];
    $data_nascimento = $_POST['data_nascimento'];
    $cpf = $_POST['cpf'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO usuarios (nome_completo, usuario, email, data_nascimento, cpf, senha) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nome_completo, $usuario, $email, $data_nascimento, $cpf, $senha]);
        
        header("Location: entrada.php?status=sucesso");
        exit();
    } catch (PDOException $e) {
    die("Erro ao salvar usuário: " . $e->getMessage());
}
}
?>