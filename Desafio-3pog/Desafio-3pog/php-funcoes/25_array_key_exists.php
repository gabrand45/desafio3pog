<?php
$chaves_vals = $busca = "";
$resultado = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $busca = trim($_POST['busca'] ?? '');
    $raw = $_POST['chaves_vals'] ?? '';
    $arr = [];
    foreach (explode(',', $raw) as $par) {
        $parts = explode(':', $par);
        if (count($parts) == 2)
            $arr[trim($parts[0])] = trim($parts[1]);
    }
    $chaves_vals = $raw;
    $resultado = array_key_exists($busca, $arr) ? "true — chave encontrada!" : "false — chave não existe.";
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>array_key_exists()</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <a class="back" href="index.html">&larr; Voltar</a>
        <h2>array_key_exists() — Verificar chave</h2>
        <?php if ($resultado !== null): ?>
            <div class="resultado">Resultado: <strong><?= $resultado ?></strong></div><?php endif; ?>
        <form method="post">
            <div><label>Array (chave:valor, separado por vírgula):<br><input type="text" name="chaves_vals"
                        value="<?= htmlspecialchars($chaves_vals) ?>" placeholder="usuario:admin, senha:123"></label>
            </div>
            <div><label>Buscar chave:<br><input type="text" name="busca"
                        value="<?= htmlspecialchars($busca) ?>"></label></div>
            <input type="submit" value="Verificar">
        </form>
    </div>
</body>

</html>