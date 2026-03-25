<?php
$base = $exp = $num = "";
$r_pow = $r_sqrt = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $bv = filter_var(trim($_POST['base'] ?? ''), FILTER_VALIDATE_FLOAT);
  $ev = filter_var(trim($_POST['exp'] ?? ''), FILTER_VALIDATE_FLOAT);
  $nv = filter_var(trim($_POST['num'] ?? ''), FILTER_VALIDATE_FLOAT);
  if ($bv !== false && $ev !== false) {
    $base = $bv;
    $exp = $ev;
    $r_pow = pow($bv, $ev);
  }
  if ($nv !== false && $nv >= 0) {
    $num = $nv;
    $r_sqrt = sqrt($nv);
  }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <title>pow() / sqrt()</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="container">
    <a class="back" href="index.html">&larr; Voltar</a>
    <h2>pow() / sqrt() — Potência e raiz</h2>
    <?php if ($r_pow !== null): ?>
      <div class="resultado">pow(<?= $base ?>, <?= $exp ?>) = <strong><?= $r_pow ?></strong></div><?php endif; ?>
    <?php if ($r_sqrt !== null): ?>
      <div class="resultado">sqrt(<?= $num ?>) = <strong><?= $r_sqrt ?></strong></div><?php endif; ?>
    <form method="post">
      <div><label>Base (pow):<br><input type="text" name="base" value="<?= htmlspecialchars($base) ?>"></label></div>
      <div><label>Expoente (pow):<br><input type="text" name="exp" value="<?= htmlspecialchars($exp) ?>"></label></div>
      <div><label>Número (sqrt):<br><input type="text" name="num" value="<?= htmlspecialchars($num) ?>"></label></div>
      <input type="submit" value="Executar">
    </form>
  </div>
</body>

</html>