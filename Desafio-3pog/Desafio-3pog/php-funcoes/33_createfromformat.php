<?php
$data_str = $formato = "";
$resultado = null;
$erros = [];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $data_str = trim($_POST['data_str'] ?? '');
  $formato = trim($_POST['formato'] ?? '');
  $dt = DateTime::createFromFormat($formato, $data_str);
  if (!$dt)
    $erros[] = "Não foi possível interpretar a data com esse formato.";
  else
    $resultado = $dt->format('Y-m-d H:i:s');
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <title>createFromFormat()</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="container">
    <a class="back" href="index.html">&larr; Voltar</a>
    <h2>createFromFormat() — Parsear data</h2>
    <?php if ($erros): ?>
      <div class="erro">
        <ul><?php foreach ($erros as $e)
          echo "<li>$e</li>"; ?></ul>
      </div><?php endif; ?>
    <?php if ($resultado !== null): ?>
      <div class="resultado">ISO: <strong><?= $resultado ?></strong></div><?php endif; ?>
    <form method="post">
      <div><label>String de data:<br><input type="text" name="data_str" value="<?= htmlspecialchars($data_str) ?>"
            placeholder="20/03/2026"></label></div>
      <div><label>Formato:<br><input type="text" name="formato" value="<?= htmlspecialchars($formato) ?>"
            placeholder="d/m/Y"></label></div>
      <input type="submit" value="Converter">
    </form>
  </div>
</body>

</html>