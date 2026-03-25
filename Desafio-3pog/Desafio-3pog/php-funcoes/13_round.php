<?php
$numero = $casas = "";
$resultado = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $v = filter_var(str_replace(',', '.', trim($_POST['numero'] ?? '')), FILTER_VALIDATE_FLOAT);
  $c = (int) ($_POST['casas'] ?? 0);
  if ($v !== false) {
    $numero = $v;
    $casas = $c;
    $resultado = round($v, $c);
  } else {
    $numero = htmlspecialchars($_POST['numero']);
  }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <title>round()</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="container">
    <a class="back" href="index.html">&larr; Voltar</a>
    <h2>round() — Arredondar</h2>
    <?php if ($resultado !== null): ?>
      <div class="resultado">round(<?= $numero ?>, <?= $casas ?>) = <strong><?= $resultado ?></strong></div>
    <?php endif; ?>
    <form method="post">
      <div><label>Número:<br><input type="text" name="numero" value="<?= htmlspecialchars($numero) ?>"></label></div>
      <div><label>Casas decimais:<br><input type="text" name="casas" value="<?= htmlspecialchars($casas) ?>"
            placeholder="0"></label></div>
      <input type="submit" value="Executar">
    </form>
  </div>
</body>

</html>