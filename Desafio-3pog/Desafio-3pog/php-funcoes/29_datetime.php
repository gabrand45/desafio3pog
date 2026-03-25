<?php
$data = "";
$resultado = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $data = trim($_POST['data'] ?? '');
  $dt = $data !== '' ? new DateTime($data) : new DateTime();
  $resultado = $dt->format('d/m/Y H:i:s');
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <title>new DateTime()</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="container">
    <a class="back" href="index.html">&larr; Voltar</a>
    <h2>new DateTime() — Criar objeto de data</h2>
    <?php if ($resultado !== null): ?>
      <div class="resultado">Formatado: <strong><?= $resultado ?></strong></div><?php endif; ?>
    <form method="post">
      <div><label>Data (deixe vazio para hoje):<br><input type="text" name="data" value="<?= htmlspecialchars($data) ?>"
            placeholder="ex: 2025-12-25"></label></div>
      <input type="submit" value="Executar">
    </form>
  </div>
</body>

</html>