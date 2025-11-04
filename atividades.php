<?php
include 'header.php';
if (!isset($_SESSION['usuario_id'])) {
    header("Location: entrada.php");
    exit();
}

$stmt = $pdo->prepare("
    SELECT a.*, u.nome_completo 
    FROM atividades a
    JOIN usuarios u ON a.usuario_id = u.id
    ORDER BY a.data_criacao DESC
");
$stmt->execute();
$atividades = $stmt->fetchAll();
?>

<h2>Atividades e Discussões</h2>

<?php if (empty($atividades)): ?>
    <p>Nenhuma atividade criada ainda.</p>
<?php else: ?>
    <ul style="list-style: none; padding: 0;">
        <?php foreach ($atividades as $atv): ?>
            <li style="border: 1px solid #ccc; padding: 1rem; margin-bottom: 1rem;">
                <h3><?php echo htmlspecialchars($atv['titulo']); ?></h3>
                <p>Criado por: <?php echo htmlspecialchars($atv['nome_completo']); ?></p>
                <p><?php echo nl2br(htmlspecialchars($atv['comentario'])); ?></p>
                <a href="participa_atividade.php?id=<?php echo $atv['id']; ?>">Ver/Participar</a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

</div>
</body>
</html>