<?php
include 'header.php';
if (!isset($_SESSION['usuario_id'])) {
    header("Location: entrada.php");
    exit();
}

$submissao_id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM submissoes WHERE id = ?");
$stmt->execute([$submissao_id]);
$submissao = $stmt->fetch();

if (!$submissao) {
    die("Submissão não encontrada.");
}
?>

<h2>Avaliar Submissão: <?php echo htmlspecialchars($submissao['titulo']); ?></h2>
<p><strong>Observações do Autor:</strong> <?php echo nl2br(htmlspecialchars($submissao['observacoes'])); ?></p>
<p><a href="<?php echo htmlspecialchars($submissao['arquivo']); ?>" target="_blank">Baixar Arquivo</a></p>

<hr>

<form action="salva_avaliacao.php" method="POST">
    <input type="hidden" name="submissao_id" value="<?php echo $submissao['id']; ?>">
    
    <div>
        <label>Veredito:</label>
        <input type="radio" id="aprovar" name="aprovado" value="1" required>
        <label for="aprovar">Aprovar</label>
        <input type="radio" id="reprovar" name="aprovado" value="0">
        <label for="reprovar">Reprovar</label>
    </div>
    
    <div>
        <label for="comentario">Comentário:</label>
        <textarea id="comentario" name="comentario" rows="5" style="width:100%;"></textarea>
    </div>
    
    <button type="submit">Enviar Avaliação</button>
</form>

</div>
</body>
</html>