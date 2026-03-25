<?php
$numero = "";
$resultado = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $v = filter_var(str_replace(',', '.', trim($_POST['numero'] ?? '')), FILTER_VALIDATE_FLOAT);
  if ($v !== false) {
    $numero = $v;
    $resultado = number_format($v, 2, ',', '.');
  } else {
    $numero = htmlspecialchars($_POST['numero']);
  }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <title>number_format()</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="container">
    <a class="back" href="index.html">&larr; Voltar</a>
    <h2>number_format() — Formatar número</h2>
    <?php if ($resultado !== null): ?>
      <div class="resultado">Formatado (BR): <strong><?= $resultado ?></strong></div><?php endif; ?>
    <form method="post">
      <div><label>Número:<br><input type="text" name="numero" value="<?= htmlspecialchars($numero) ?>"
            placeholder="ex: 1250.75"></label></div>
      <input type="submit" value="Executar">
    </form>
  </div>
</body>

</html>