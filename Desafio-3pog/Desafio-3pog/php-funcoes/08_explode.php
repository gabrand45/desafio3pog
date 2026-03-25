<?php
$texto = $delimitador = "";
$resultado = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $texto = $_POST['texto'] ?? '';
  $delimitador = $_POST['delimitador'] ?? ',';
  $resultado = explode($delimitador, $texto);
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <title>explode()</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="container">
    <a class="back" href="index.html">&larr; Voltar</a>
    <h2>explode() — Dividir string em array</h2>
    <?php if ($resultado !== null): ?>
      <div class="resultado">
        Array gerado (<?= count($resultado) ?> itens):<br>
        <?php foreach ($resultado as $i => $v): ?>
          [<?= $i ?>] => <strong><?= htmlspecialchars(trim($v)) ?></strong><br>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
    <form method="post">
      <div><label>Texto:<br><input type="text" name="texto" value="<?= htmlspecialchars($texto) ?>"
            placeholder="ex: a,b,c"></label></div>
      <div><label>Delimitador:<br><input type="text" name="delimitador" value="<?= htmlspecialchars($delimitador) ?>"
            placeholder=","></label></div>
      <input type="submit" value="Executar">
    </form>
  </div>
</body>

</html>