<?php
$texto = $inicio = $comp = "";
$resultado = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $texto = $_POST['texto'] ?? '';
  $inicio = (int) ($_POST['inicio'] ?? 0);
  $comp_raw = trim($_POST['comp'] ?? '');
  $resultado = $comp_raw !== '' ? substr($texto, $inicio, (int) $comp_raw) : substr($texto, $inicio);
  $comp = $comp_raw;
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <title>substr()</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="container">
    <a class="back" href="index.html">&larr; Voltar</a>
    <h2>substr() — Extrair parte da string</h2>
    <?php if ($resultado !== null): ?>
      <div class="resultado">Resultado: <strong><?= htmlspecialchars($resultado) ?></strong></div><?php endif; ?>
    <form method="post">
      <div><label>Texto:<br><input type="text" name="texto" value="<?= htmlspecialchars($texto) ?>"></label></div>
      <div><label>Início:<br><input type="text" name="inicio" value="<?= htmlspecialchars($inicio) ?>"></label></div>
      <div><label>Comprimento (opcional):<br><input type="text" name="comp"
            value="<?= htmlspecialchars($comp) ?>"></label></div>
      <input type="submit" value="Executar">
    </form>
  </div>
</body>

</html>