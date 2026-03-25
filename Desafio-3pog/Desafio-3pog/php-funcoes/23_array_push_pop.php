<?php
$lista = $novo = "";
$r_push = $r_pop = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $lista = $_POST['lista'] ?? '';
  $novo = $_POST['novo'] ?? '';
  $arr = array_filter(array_map('trim', explode(',', $lista)));
  $arr = array_values($arr);
  if ($novo !== '') {
    array_push($arr, trim($novo));
    $r_push = $arr;
  }
  $popped = array_pop($arr);
  $r_pop = ['removido' => $popped, 'restante' => $arr];
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <title>array_push() / pop()</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="container">
    <a class="back" href="index.html">&larr; Voltar</a>
    <h2>array_push() / array_pop()</h2>
    <?php if ($r_push !== null): ?>
      <div class="resultado">Após push: <strong><?= implode(', ', $r_push) ?></strong></div><?php endif; ?>
    <?php if ($r_pop !== null): ?>
      <div class="resultado">Removido (pop): <strong><?= htmlspecialchars($r_pop['removido']) ?></strong><br>Restante:
        <strong><?= implode(', ', $r_pop['restante']) ?></strong></div><?php endif; ?>
    <form method="post">
      <div><label>Lista (vírgula):<br><input type="text" name="lista" value="<?= htmlspecialchars($lista) ?>"
            placeholder="Arroz, Feijão, Macarrão"></label></div>
      <div><label>Novo item (push):<br><input type="text" name="novo" value="<?= htmlspecialchars($novo) ?>"></label>
      </div>
      <input type="submit" value="Executar">
    </form>
  </div>
</body>

</html>