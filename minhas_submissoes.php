<?php
include 'header.php';
if (!isset($_SESSION['usuario_id'])) {
    header("Location: entrada.php");
    exit();
}

$usuario_id = $_SESSION['usuario_id'];

$stmt = $pdo->prepare("SELECT * FROM submissoes WHERE usuario_id = ? ORDER BY data_submissao DESC");
$stmt->execute([$usuario_id]);
$submissoes = $stmt->fetchAll();
?>

<h2>Minhas Submissões</h2>

<?php if (empty($submissoes)): ?>
    <p>Você ainda não enviou nenhuma submissão.</p>
<?php else: ?>
    <ul style="list-style: none; padding: 0;">
        <?php foreach ($submissoes as $sub): ?>
            <li style="border: 1px solid #ccc; padding: 1rem; margin-bottom: 1rem;">
                <h3><?php echo htmlspecialchars($sub['titulo']); ?></h3>
                <p>Enviado em: <?php echo date('d/m/Y H:i', strtotime($sub['data_submissao'])); ?></p>
                <a href="<?php echo htmlspecialchars($sub['arquivo']); ?>" target="_blank">Ver Arquivo</a> |
                <a href="visualiza_submissao.php?id=<?php echo $sub['id']; ?>">Ver Avaliações</a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

</div>
</body>
</html>