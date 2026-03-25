<?php
$valor = "";
$resultado = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $valor = $_POST['valor'] ?? '';
  $resultado = is_numeric($valor) ? "true (é numérico)" : "false (não é numérico)";
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <title>is_numeric()</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="container">
    <a class="back" href="index.html">&larr; Voltar</a>
    <h2>is_numeric() — Verificar se é número</h2>
    <?php if ($resultado !== null): ?>
      <div class="resultado">is_numeric("<?= htmlspecialchars($valor) ?>") = <strong><?= $resultado ?></strong></div>
    <?php endif; ?>
    <form method="post">
      <div><label>Valor:<br><input type="text" name="valor" value="<?= htmlspecialchars($valor) ?>"
            placeholder='ex: "123" ou "abc"'></label></div>
      <input type="submit" value="Verificar">
    </form>
  </div>
</body>

</html>