<?php
include 'header.php';
if (!isset($_SESSION['usuario_id'])) {
    header("Location: entrada.php");
    exit();
}

$usuario_id_logado = $_SESSION['usuario_id'];

$stmt = $pdo->prepare("
    SELECT s.*, u.nome_completo 
    FROM submissoes s
    JOIN usuarios u ON s.usuario_id = u.id
    WHERE s.usuario_id != ?
    ORDER BY s.data_submissao DESC
");
$stmt->execute([$usuario_id_logado]);
$submissoes = $stmt->fetchAll();
?>

<h2>Submissões para Avaliar</h2>

<?php if (empty($submissoes)): ?>
    <p>Nenhuma submissão de outros usuários encontrada.</p>
<?php else: ?>
    <ul style="list-style: none; padding: 0;">
        <?php foreach ($submissoes as $sub): ?>
            <li style="border: 1px solid #ccc; padding: 1rem; margin-bottom: 1rem;">
                <h3><?php echo htmlspecialchars($sub['titulo']); ?></h3>
                <p>Enviado por: <?php echo htmlspecialchars($sub['nome_completo']); ?></p>
                <p><?php echo nl2br(htmlspecialchars($sub['observacoes'])); ?></p>
                <a href="<?php echo htmlspecialchars($sub['arquivo']); ?>" target="_blank">Ver Arquivo</a> |
                <a href="avalia_submissao.php?id=<?php echo $sub['id']; ?>">Avaliar</a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

</div>
</body>
</html>