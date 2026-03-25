<?php
$numeros = "";
$r_max = $r_min = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $numeros = $_POST['numeros'] ?? '';
  $arr = array_filter(array_map(function ($v) {
    return filter_var(str_replace(',', '.', trim($v)), FILTER_VALIDATE_FLOAT);
  }, explode(',', $numeros)), fn($v) => $v !== false);
  if (count($arr) > 0) {
    $r_max = max($arr);
    $r_min = min($arr);
  }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <title>max() / min()</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="container">
    <a class="back" href="index.html">&larr; Voltar</a>
    <h2>max() / min() — Maior e menor valor</h2>
    <?php if ($r_max !== null): ?>
      <div class="resultado">max = <strong><?= $r_max ?></strong><br>min = <strong><?= $r_min ?></strong></div>
    <?php endif; ?>
    <form method="post">
      <div><label>Números (separados por vírgula):<br><input type="text" name="numeros"
            value="<?= htmlspecialchars($numeros) ?>" placeholder="ex: 5, 10, 2, 8"></label></div>
      <input type="submit" value="Executar">
    </form>
  </div>
</body>

</html>