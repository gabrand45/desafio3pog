<?php
$nome = $idade = "";
$resultado = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nome = $_POST['nome'] ?? '';
  $idade = $_POST['idade'] ?? '';
  $resultado = sprintf("O nome dela é %s e ela tem %d anos.", $nome, (int) $idade);
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <title>sprintf()</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="container">
    <a class="back" href="index.html">&larr; Voltar</a>
    <h2>sprintf() — String formatada</h2>
    <?php if ($resultado !== null): ?>
      <div class="resultado">Resultado: <strong><?= htmlspecialchars($resultado) ?></strong></div><?php endif; ?>
    <form method="post">
      <div><label>Nome:<br><input type="text" name="nome" value="<?= htmlspecialchars($nome) ?>"></label></div>
      <div><label>Idade:<br><input type="text" name="idade" value="<?= htmlspecialchars($idade) ?>"></label></div>
      <input type="submit" value="Executar">
    </form>
  </div>
</body>

</html>