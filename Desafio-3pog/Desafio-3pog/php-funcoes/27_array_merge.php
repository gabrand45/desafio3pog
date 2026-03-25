<?php
$arr1 = $arr2 = "";
$resultado = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $arr1 = $_POST['arr1'] ?? '';
  $arr2 = $_POST['arr2'] ?? '';
  $a1 = array_map('trim', explode(',', $arr1));
  $a2 = array_map('trim', explode(',', $arr2));
  $resultado = array_merge($a1, $a2);
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <title>array_merge()</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="container">
    <a class="back" href="index.html">&larr; Voltar</a>
    <h2>array_merge() — Mesclar arrays</h2>
    <?php if ($resultado !== null): ?>
      <div class="resultado">Resultado: <strong><?= implode(', ', $resultado) ?></strong></div><?php endif; ?>
    <form method="post">
      <div><label>Array 1 (vírgula):<br><input type="text" name="arr1" value="<?= htmlspecialchars($arr1) ?>"
            placeholder="a, b"></label></div>
      <div><label>Array 2 (vírgula):<br><input type="text" name="arr2" value="<?= htmlspecialchars($arr2) ?>"
            placeholder="c, d"></label></div>
      <input type="submit" value="Mesclar">
    </form>
  </div>
</body>

</html>