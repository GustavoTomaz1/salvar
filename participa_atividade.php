<?php
include 'header.php';
if (!isset($_SESSION['usuario_id'])) {
    header("Location: entrada.php");
    exit();
}

$atividade_id = $_GET['id'];

$stmt = $pdo->prepare("
    SELECT a.*, u.nome_completo 
    FROM atividades a 
    JOIN usuarios u ON a.usuario_id = u.id 
    WHERE a.id = ?
");
$stmt->execute([$atividade_id]);
$atividade = $stmt->fetch();

if (!$atividade) {
    die("Atividade não encontrada.");
}

$stmt_part = $pdo->prepare("
    SELECT p.*, u.nome_completo 
    FROM participacoes p
    JOIN usuarios u ON p.usuario_id = u.id
    WHERE p.atividade_id = ?
    ORDER BY p.data_participacao ASC
");
$stmt_part->execute([$atividade_id]);
$participacoes = $stmt_part->fetchAll();
?>

<h2>Atividade: <?php echo htmlspecialchars($atividade['titulo']); ?></h2>
<p><strong>Criado por:</strong> <?php echo htmlspecialchars($atividade['nome_completo']); ?></p>
<div style="background: #f9f9f9; border: 1px solid #eee; padding: 1rem; margin-bottom: 1rem;">
    <?php echo nl2br(htmlspecialchars($atividade['comentario'])); ?>
</div>

<hr>
<h3>Participações</h3>

<?php if (empty($participacoes)): ?>
    <p>Ninguém participou ainda.</p>
<?php else: ?>
    <?php foreach ($participacoes as $part): ?>
        <div style="border-bottom: 1px solid #eee; padding: 1rem 0;">
            <strong><?php echo htmlspecialchars($part['nome_completo']); ?></strong>
            <small>(<?php echo date('d/m/Y H:i', strtotime($part['data_participacao'])); ?>)</small>
            <p><?php echo nl2br(htmlspecialchars($part['comentario'])); ?></p>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<hr>
<h3>Responder</h3>
<form action="salva_participacao.php" method="POST">
    <input type="hidden" name="atividade_id" value="<?php echo $atividade['id']; ?>">
    <div>
        <label for="comentario">Seu comentário:</label>
        <textarea id="comentario" name="comentario" rows="5" required style="width: 100%; box-sizing: border-box;"></textarea>
    </div>
    <button type="submit">Enviar</button>
</form>

</div>
</body>
</html>