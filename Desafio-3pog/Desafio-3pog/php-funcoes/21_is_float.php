<?php
$valor = "";
$resultado = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $valor = $_POST['valor'] ?? '';
  $cast = is_numeric($valor) ? (strpos($valor, '.') !== false ? (float) $valor : (int) $valor) : $valor;
  $resultado = is_float($cast) ? "true (é float)" : "false (não é float)";
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <title>is_float()</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="container">
    <a class="back" href="index.html">&larr; Voltar</a>
    <h2>is_float() — Verificar se é decimal</h2>
    <?php if ($resultado !== null): ?>
      <div class="resultado">is_float(<?= htmlspecialchars($valor) ?>) = <strong><?= $resultado ?></strong></div>
    <?php endif; ?>
    <form method="post">
      <div><label>Valor:<br><input type="text" name="valor" value="<?= htmlspecialchars($valor) ?>"
            placeholder='ex: 12.5 ou 123'></label></div>
      <input type="submit" value="Verificar">
    </form>
  </div>
</body>

</html>