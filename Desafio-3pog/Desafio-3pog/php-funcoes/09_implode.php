<?php
$itens = $separador = "";
$resultado = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $itens = $_POST['itens'] ?? '';
  $separador = $_POST['separador'] ?? ', ';
  $array = array_map('trim', explode("\n", $itens));
  $array = array_filter($array);
  $resultado = implode($separador, $array);
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <title>implode()</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="container">
    <a class="back" href="index.html">&larr; Voltar</a>
    <h2>implode() — Juntar array em string</h2>
    <?php if ($resultado !== null): ?>
      <div class="resultado">Resultado: <strong><?= htmlspecialchars($resultado) ?></strong></div><?php endif; ?>
    <form method="post">
      <div><label>Itens (um por linha):<br><textarea name="itens" rows="4"
            style="width:260px;font-size:14px;padding:6px"><?= htmlspecialchars($itens) ?></textarea></label></div>
      <div><label>Separador:<br><input type="text" name="separador" value="<?= htmlspecialchars($separador) ?>"></label>
      </div>
      <input type="submit" value="Executar">
    </form>
  </div>
</body>

</html>