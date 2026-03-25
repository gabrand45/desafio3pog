<?php
$texto = "";
$resultado = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $texto = $_POST['texto'] ?? '';
  $resultado = trim($texto);
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <title>trim()</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="container">
    <a class="back" href="index.html">&larr; Voltar</a>
    <h2>trim() — Remover espaços</h2>
    <?php if ($resultado !== null): ?>
      <div class="resultado">Antes: "<strong><?= htmlspecialchars($texto) ?></strong>" → Depois:
        "<strong><?= htmlspecialchars($resultado) ?></strong>"</div><?php endif; ?>
    <form method="post">
      <div><label>Texto (com espaços nas bordas):<br><input type="text" name="texto"
            value="<?= htmlspecialchars($texto) ?>"></label></div>
      <input type="submit" value="Executar">
    </form>
  </div>
</body>

</html>
