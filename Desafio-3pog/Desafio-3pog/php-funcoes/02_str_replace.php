<?php
$texto = $busca = $substituto = "";
$resultado = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $texto = $_POST['texto'] ?? '';
  $busca = $_POST['busca'] ?? '';
  $substituto = $_POST['substituto'] ?? '';
  $resultado = str_replace($busca, $substituto, $texto);
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <title>str_replace()</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="container">
    <a class="back" href="index.html">&larr; Voltar</a>
    <h2>str_replace() — Substituir texto</h2>
    <?php if ($resultado !== null): ?>
      <div class="resultado">Resultado: <strong><?= htmlspecialchars($resultado) ?></strong></div><?php endif; ?>
    <form method="post">
      <div><label>Texto:<br><input type="text" name="texto" value="<?= htmlspecialchars($texto) ?>"></label></div>
      <div><label>Buscar:<br><input type="text" name="busca" value="<?= htmlspecialchars($busca) ?>"></label></div>
      <div><label>Substituir por:<br><input type="text" name="substituto"
            value="<?= htmlspecialchars($substituto) ?>"></label></div>
      <input type="submit" value="Executar">
    </form>
  </div>
</body>

</html>