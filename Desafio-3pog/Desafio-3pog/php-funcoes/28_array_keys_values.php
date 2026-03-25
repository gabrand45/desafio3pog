<?php
$raw = "";
$r_keys = $r_vals = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $raw = $_POST['raw'] ?? '';
  $arr = [];
  foreach (explode(',', $raw) as $par) {
    $parts = explode(':', $par);
    if (count($parts) == 2)
      $arr[trim($parts[0])] = trim($parts[1]);
  }
  $r_keys = array_keys($arr);
  $r_vals = array_values($arr);
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <title>array_keys() / values()</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="container">
    <a class="back" href="index.html">&larr; Voltar</a>
    <h2>array_keys() / array_values()</h2>
    <?php if ($r_keys !== null): ?>
      <div class="resultado">array_keys(): <strong><?= implode(', ', $r_keys) ?></strong><br>array_values():
        <strong><?= implode(', ', $r_vals) ?></strong></div>
    <?php endif; ?>
    <form method="post">
      <div><label>Array (chave:valor, vírgula):<br><input type="text" name="raw" value="<?= htmlspecialchars($raw) ?>"
            placeholder="Brasil:Brasília, Portugal:Lisboa"></label></div>
      <input type="submit" value="Executar">
    </form>
  </div>
</body>

</html>