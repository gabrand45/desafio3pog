<?php
$texto = "";
$resultado = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $texto = $_POST['texto'] ?? '';
  $resultado = strtolower($texto);
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <title>strtolower()</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="container">
    <a class="back" href="index.html">&larr; Voltar</a>
    <h2>strtolower() — Converter para minúsculas</h2>
    <?php if ($resultado !== null): ?>
      <div class="resultado">Resultado: <strong><?= htmlspecialchars($resultado) ?></strong></div><?php endif; ?>
    <form method="post">
      <div><label>Texto:<br><input type="text" name="texto" value="<?= htmlspecialchars($texto) ?>"></label></div>
      <input type="submit" value="Executar">
    </form>
  </div>
</body>

</html>