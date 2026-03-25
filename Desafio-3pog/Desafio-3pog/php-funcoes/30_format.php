<?php
$formato = "d/m/Y H:i:s";
$resultado = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $formato = $_POST['formato'] ?? 'd/m/Y H:i:s';
  $dt = new DateTime();
  $resultado = $dt->format($formato);
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <title>format()</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="container">
    <a class="back" href="index.html">&larr; Voltar</a>
    <h2>format() — Formatar data</h2>
    <p style="font-size:13px;color:#555;margin-bottom:14px">Y=ano, m=mês, d=dia, H=hora, i=min, s=seg</p>
    <?php if ($resultado !== null): ?>
      <div class="resultado">Resultado: <strong><?= htmlspecialchars($resultado) ?></strong></div><?php endif; ?>
    <form method="post">
      <div><label>Formato:<br><input type="text" name="formato" value="<?= htmlspecialchars($formato) ?>"></label></div>
      <input type="submit" value="Formatar agora">
    </form>
  </div>
</body>

</html>