<?php
$data1 = $data2 = "";
$resultado = null;
$erros = [];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $data1 = trim($_POST['data1'] ?? '');
    $data2 = trim($_POST['data2'] ?? '');
    $dt1 = DateTime::createFromFormat('d/m/Y', $data1);
    $dt2 = DateTime::createFromFormat('d/m/Y', $data2);
    if (!$dt1)
        $erros[] = "Data 1 inválida (use dd/mm/aaaa).";
    if (!$dt2)
        $erros[] = "Data 2 inválida (use dd/mm/aaaa).";
    if (count($erros) == 0) {
        $diff = $dt1->diff($dt2);
        $resultado = ['anos' => $diff->y, 'meses' => $diff->m, 'dias_total' => $diff->days];
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>diff()</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <a class="back" href="index.html">&larr; Voltar</a>
        <h2>diff() — Diferença entre datas</h2>
        <?php if ($erros): ?>
            <div class="erro">
                <ul><?php foreach ($erros as $e)
                    echo "<li>$e</li>"; ?></ul>
            </div><?php endif; ?>
        <?php if ($resultado !== null): ?>
            <div class="resultado"><?= $resultado['anos'] ?> anos, <?= $resultado['meses'] ?> meses<br>Total de dias:
                <strong><?= $resultado['dias_total'] ?></strong></div><?php endif; ?>
        <form method="post">
            <div><label>Data 1 (dd/mm/aaaa):<br><input type="text" name="data1" value="<?= htmlspecialchars($data1) ?>"
                        placeholder="01/01/1990"></label></div>
            <div><label>Data 2 (dd/mm/aaaa):<br><input type="text" name="data2" value="<?= htmlspecialchars($data2) ?>"
                        placeholder="13/03/2026"></label></div>
            <input type="submit" value="Calcular">
        </form>
    </div>
</body>

</html>