<?php
$itens = "";
$resultado = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $itens = $_POST['itens'] ?? '';
  $arr = array_filter(array_map('trim', explode(',', $itens)));
  $resultado = count($arr);
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <title>count()</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="container">
    <a class="back" href="index.html">&larr; Voltar</a>
    <h2>count() — Contar elementos</h2>
    <?php if ($resultado !== null): ?>
      <div class="resultado">count() = <strong><?= $resultado ?></strong></div><?php endif; ?>
    <form method="post">
      <div><label>Itens (separados por vírgula):<br><input type="text" name="itens"
            value="<?= htmlspecialchars($itens) ?>" placeholder="Maçã, Banana, Laranja"></label></div>
      <input type="submit" value="Contar">
    </form>
  </div>
</body>

</html>