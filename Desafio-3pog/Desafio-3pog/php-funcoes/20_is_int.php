<?php
$valor = "";
$resultado = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $valor = $_POST['valor'] ?? '';
  $cast = is_numeric($valor) ? (strpos($valor, '.') === false ? (int) $valor : (float) $valor) : $valor;
  $resultado = is_int($cast) ? "true (é inteiro)" : "false (não é inteiro)";
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <title>is_int()</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="container">
    <a class="back" href="index.html">&larr; Voltar</a>
    <h2>is_int() — Verificar se é inteiro</h2>
    <?php if ($resultado !== null): ?>
      <div class="resultado">is_int(<?= htmlspecialchars($valor) ?>) = <strong><?= $resultado ?></strong></div>
    <?php endif; ?>
    <form method="post">
      <div><label>Valor:<br><input type="text" name="valor" value="<?= htmlspecialchars($valor) ?>"
            placeholder='ex: 123 ou 12.5'></label></div>
      <input type="submit" value="Verificar">
    </form>
  </div>
</body>

</html>