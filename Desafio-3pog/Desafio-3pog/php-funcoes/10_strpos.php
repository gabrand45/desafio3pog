<?php
$texto = $busca = "";
$resultado = null;
$encontrou = false;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $texto = $_POST['texto'] ?? '';
  $busca = $_POST['busca'] ?? '';
  $pos = strpos($texto, $busca);
  if ($pos !== false) {
    $encontrou = true;
    $resultado = $pos;
  } else {
    $encontrou = false;
    $resultado = -1;
  }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <title>strpos()</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="container">
    <a class="back" href="index.html">&larr; Voltar</a>
    <h2>strpos() — Encontrar posição</h2>
    <?php if ($resultado !== null): ?>
      <div class="resultado">
        <?php if ($encontrou): ?>
          Encontrado na posição: <strong><?= $resultado ?></strong>
        <?php else: ?>
          <strong>"<?= htmlspecialchars($busca) ?>"</strong> não encontrado.
        <?php endif; ?>
      </div>
    <?php endif; ?>
    <form method="post">
      <div><label>Texto:<br><input type="text" name="texto" value="<?= htmlspecialchars($texto) ?>"></label></div>
      <div><label>Buscar:<br><input type="text" name="busca" value="<?= htmlspecialchars($busca) ?>"></label></div>
      <input type="submit" value="Executar">
    </form>
  </div>
</body>

</html>