<?php
$texto = $resultado = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $texto = $_POST['texto'] ?? '';
  $resultado = strlen($texto);
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <title>strlen()</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="container">
    <a class="back" href="index.html">&larr; Voltar</a>
    <h2>strlen() — Contar caracteres</h2>
    <?php if ($resultado !== ""): ?>
      <div class="resultado">strlen("<?= htmlspecialchars($texto) ?>") = <strong><?= $resultado ?></strong></div>
    <?php endif; ?>
    <form method="post">
      <div><label>Texto:<br><input type="text" name="texto" value="<?= htmlspecialchars($texto) ?>"></label></div>
      <input type="submit" value="Executar">
    </form>
  </div>
</body>

</html>