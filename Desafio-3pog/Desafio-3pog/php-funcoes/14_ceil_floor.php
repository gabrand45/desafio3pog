<?php
$numero = "";
$r_ceil = $r_floor = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $v = filter_var(str_replace(',', '.', trim($_POST['numero'] ?? '')), FILTER_VALIDATE_FLOAT);
  if ($v !== false) {
    $numero = $v;
    $r_ceil = ceil($v);
    $r_floor = floor($v);
  } else {
    $numero = htmlspecialchars($_POST['numero']);
  }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <title>ceil() / floor()</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="container">
    <a class="back" href="index.html">&larr; Voltar</a>
    <h2>ceil() / floor() — Arredondar para cima/baixo</h2>
    <?php if ($r_ceil !== null): ?>
      <div class="resultado">ceil(<?= $numero ?>) = <strong><?= $r_ceil ?></strong><br>floor(<?= $numero ?>) =
        <strong><?= $r_floor ?></strong></div>
    <?php endif; ?>
    <form method="post">
      <div><label>Número:<br><input type="text" name="numero" value="<?= htmlspecialchars($numero) ?>"></label></div>
      <input type="submit" value="Executar">
    </form>
  </div>
</body>

</html>