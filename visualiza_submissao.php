<?php
include 'header.php';
if (!isset($_SESSION['usuario_id'])) {
    header("Location: entrada.php");
    exit();
}

$submissao_id = $_GET['id'];
$usuario_id = $_SESSION['usuario_id'];

$stmt = $pdo->prepare("SELECT * FROM submissoes WHERE id = ? AND usuario_id = ?");
$stmt->execute([$submissao_id, $usuario_id]);
$submissao = $stmt->fetch();

if (!$submissao) {
    die("Submissão não encontrada ou não pertence a você.");
}

$stmt_avaliacoes = $pdo->prepare("
    SELECT a.*, u.nome_completo 
    FROM avaliacoes a
    JOIN usuarios u ON a.usuario_id = u.id
    WHERE a.submissao_id = ?
    ORDER BY a.data_avaliacao DESC
");
$stmt_avaliacoes->execute([$submissao_id]);
$avaliacoes = $stmt_avaliacoes->fetchAll();
?>

<h2>Submissão: <?php echo htmlspecialchars($submissao['titulo']); ?></h2>
<p><a href="<?php echo htmlspecialchars($submissao['arquivo']); ?>" target="_blank">Ver Arquivo Original</a></p>

<hr>
<h3>Avaliações Recebidas</h3>

<?php if (empty($avaliacoes)): ?>
    <p>Nenhuma avaliação recebida ainda.</p>
<?php else: ?>
    <?php foreach ($avaliacoes as $aval): ?>
        <div style="border: 1px solid #eee; padding: 1rem; margin-bottom: 1rem;">
            <p>
                <strong>Avaliador:</strong> <?php echo htmlspecialchars($aval['nome_completo']); ?>
                <br>
                <strong>Veredito:</strong> <?php echo $aval['aprovado'] ? 'Aprovado' : 'Reprovado'; ?>
            </p>
            <p><?php echo nl2br(htmlspecialchars($aval['comentario'])); ?></p>
            <small>Em: <?php echo date('d/m/Y H:i', strtotime($aval['data_avaliacao'])); ?></small>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

</div>
</body>
</html>