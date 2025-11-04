<?php
include 'header.php';
if (!isset($_SESSION['usuario_id'])) {
    header("Location: entrada.php");
    exit();
}

$usuario_id = $_SESSION['usuario_id'];

$stmt = $pdo->prepare("SELECT * FROM atividades WHERE usuario_id = ? ORDER BY data_criacao DESC");
$stmt->execute([$usuario_id]);
$atividades = $stmt->fetchAll();
?>

<h2>Minhas Atividades Criadas</h2>

<?php if (empty($atividades)): ?>
    <p>Você ainda não criou nenhuma atividade.</p>
<?php else: ?>
    <?php foreach ($atividades as $atv): ?>
        <div style="border: 1px solid #ccc; padding: 1rem; margin-bottom: 1rem;">
            <h3><?php echo htmlspecialchars($atv['titulo']); ?></h3>
            <p><?php echo nl2br(htmlspecialchars($atv['comentario'])); ?></p>
            <hr>
            <h4>Comentários recebidos:</h4>
            
            <?php
            $stmt_part = $pdo->prepare("
                SELECT p.*, u.nome_completo 
                FROM participacoes p
                JOIN usuarios u ON p.usuario_id = u.id
                WHERE p.atividade_id = ?
                ORDER BY p.data_participacao ASC
            ");
            $stmt_part->execute([$atv['id']]);
            $participacoes = $stmt_part->fetchAll();
            ?>
            
            <?php if (empty($participacoes)): ?>
                <p><small>Nenhum comentário ainda.</small></p>
            <?php else: ?>
                <?php foreach ($participacoes as $part): ?>
                    <div style="border-bottom: 1px dotted #eee; padding: 0.5rem 0;">
                        <strong><?php echo htmlspecialchars($part['nome_completo']); ?>:</strong>
                        <span><?php echo htmlspecialchars($part['comentario']); ?></span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

</div>
</body>
</html> 