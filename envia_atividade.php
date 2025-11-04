<?php
include 'header.php';
if (!isset($_SESSION['usuario_id'])) {
    header("Location: entrada.php");
    exit();
}
?>

<h2>Criar Nova Atividade</h2>
<form action="salva_atividade.php" method="POST">
    <div>
        <label for="titulo">Título:</label>
        <input type="text" id="titulo" name="titulo" required style="width: 100%; box-sizing: border-box;">
    </div>
    <div>
        <label for="comentario">Comentário/Descrição:</label>
        <textarea id="comentario" name="comentario" rows="6" required style="width: 100%; box-sizing: border-box;"></textarea>
    </div>
    <button type="submit">Criar Atividade</button>
</form>

</div>
</body>
</html>