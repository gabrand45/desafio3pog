<?php
$modificador = "+10 days";
$resultado = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $modificador = $_POST['modificador'] ?? '+10 days';
  $dt = new DateTime();
  $antes = $dt->format('d/m/Y');
  $dt->modify($modificador);
  $resultado = ['antes' => $antes, 'depois' => $dt->format('d/m/Y')];
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <title>modify()</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="container">
    <a class="back" href="index.html">&larr; Voltar</a>
    <h2>modify() — Modificar data</h2>
    <?php if ($resultado !== null): ?>
      <div class="resultado">Antes: <strong><?= $resultado['antes'] ?></strong><br>Depois:
        <strong><?= $resultado['depois'] ?></strong></div><?php endif; ?>
    <form method="post">
      <div><label>Modificador:<br><input type="text" name="modificador" value="<?= htmlspecialchars($modificador) ?>"
            placeholder="ex: +10 days, -1 month"></label></div>
      <input type="submit" value="Aplicar">
    </form>
  </div>
</body>

</html>