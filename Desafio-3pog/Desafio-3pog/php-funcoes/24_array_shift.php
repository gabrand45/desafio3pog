<?php
$lista = "";
$resultado = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $lista = $_POST['lista'] ?? '';
  $arr = array_values(array_filter(array_map('trim', explode(',', $lista))));
  $primeiro = array_shift($arr);
  $resultado = ['removido' => $primeiro, 'restante' => $arr];
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <title>array_shift()</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="container">
    <a class="back" href="index.html">&larr; Voltar</a>
    <h2>array_shift() — Remover primeiro elemento</h2>
    <?php if ($resultado !== null): ?>
      <div class="resultado">Removido: <strong><?= htmlspecialchars($resultado['removido']) ?></strong><br>Restante:
        <strong><?= implode(', ', $resultado['restante']) ?></strong></div><?php endif; ?>
    <form method="post">
      <div><label>Lista (vírgula):<br><input type="text" name="lista" value="<?= htmlspecialchars($lista) ?>"
            placeholder="Arroz, Feijão, Macarrão"></label></div>
      <input type="submit" value="Executar">
    </form>
  </div>
</body>

</html>