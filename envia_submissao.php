<?php
include 'header.php';
if (!isset($_SESSION['usuario_id'])) {
    header("Location: entrada.php");
    exit();
}
?>

<h2>Enviar Submissão</h2>
<form action="salva_submissao.php" method="POST" enctype="multipart/form-data">
    <div>
        <label for="titulo">Título do Trabalho:</label>
        <input type="text" id="titulo" name="titulo" required>
    </div>
    <div>
        <label for="observacoes">Observações:</label>
        <textarea id="observacoes" name="observacoes" rows="4"></textarea>
    </div>
    <div>
        <label for="arquivo">Arquivo (PDF ou TXT):</label>
        <input type="file" id="arquivo" name="arquivo" accept=".pdf,.txt" required>
    </div>
    <button type="submit">Enviar</button>
</form>

</div>
</body>
</html>