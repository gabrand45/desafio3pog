<?php
$lista = $busca = "";
$resultado = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $lista = $_POST['lista'] ?? '';
  $busca = trim($_POST['busca'] ?? '');
  $arr = array_map('trim', explode(',', $lista));
  $resultado = in_array($busca, $arr) ? "true — valor encontrado!" : "false — valor não está no array.";
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <title>in_array()</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="container">
    <a class="back" href="index.html">&larr; Voltar</a>
    <h2>in_array() — Verificar valor</h2>
    <?php if ($resultado !== null): ?>
      <div class="resultado">Resultado: <strong><?= $resultado ?></strong></div><?php endif; ?>
    <form method="post">
      <div><label>Lista (vírgula):<br><input type="text" name="lista" value="<?= htmlspecialchars($lista) ?>"
            placeholder="ler, escrever, executar"></label></div>
      <div><label>Buscar valor:<br><input type="text" name="busca" value="<?= htmlspecialchars($busca) ?>"></label>
      </div>
      <input type="submit" value="Verificar">
    </form>
  </div>
</body>

</html>