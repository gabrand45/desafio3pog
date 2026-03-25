<?php
$min = $max = "";
$resultado = null;
$erros = [];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $minv = filter_var(trim($_POST['min'] ?? ''), FILTER_VALIDATE_INT);
  $maxv = filter_var(trim($_POST['max'] ?? ''), FILTER_VALIDATE_INT);
  if ($minv === false)
    $erros[] = "Mínimo inválido.";
  else
    $min = $minv;
  if ($maxv === false)
    $erros[] = "Máximo inválido.";
  else
    $max = $maxv;
  if (count($erros) == 0 && $min < $max)
    $resultado = mt_rand($min, $max);
  elseif (count($erros) == 0)
    $erros[] = "Mínimo deve ser menor que máximo.";
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <title>rand()</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="container">
    <a class="back" href="index.html">&larr; Voltar</a>
    <h2>rand() — Número aleatório</h2>
    <?php if ($erros): ?>
      <div class="erro">
        <ul><?php foreach ($erros as $e)
          echo "<li>$e</li>"; ?></ul>
      </div><?php endif; ?>
    <?php if ($resultado !== null): ?>
      <div class="resultado">mt_rand(<?= $min ?>, <?= $max ?>) = <strong><?= $resultado ?></strong></div><?php endif; ?>
    <form method="post">
      <div><label>Mínimo:<br><input type="text" name="min" value="<?= htmlspecialchars($min) ?>"></label></div>
      <div><label>Máximo:<br><input type="text" name="max" value="<?= htmlspecialchars($max) ?>"></label></div>
      <input type="submit" value="Gerar">
    </form>
  </div>
</body>

</html>