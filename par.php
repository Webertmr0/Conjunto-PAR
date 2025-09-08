<?php
$erro = "";
$pares = [];
$valorInformado = $_POST['max'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitiza e valida inteiro
    $max = filter_var($_POST['max'], FILTER_VALIDATE_INT);

    if ($max === false) {
        $erro = "Digite um número inteiro válido.";
    } elseif ($max <= 1) {
        $erro = "O número deve ser maior que 1.";
    } else {
        // Gera pares de 1 até $max (usando for)
        for ($i = 2; $i <= $max; $i += 2) {
            $pares[] = $i;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Números Pares</title>
    <link rel="stylesheet" href="stylespar.css?v=1">
</head>

<body>
    <div class="card">
        <h2>Números pares até o valor informado</h2>

        <form method="post" class="form">
            <label for="max">Digite um número (maior que 1):</label>
            <input type="number" id="max" name="max" min="2" required
                value="<?= htmlspecialchars($valorInformado, ENT_QUOTES) ?>">
            <button type="submit" class="btn">Gerar</button>
            <a class="btn btn-limpar" href="par.php">Limpar</a>
        </form>

        <?php if ($erro): ?>
            <p class="alerta erro"><?= htmlspecialchars($erro, ENT_QUOTES) ?></p>
        <?php endif; ?>

        <?php if (!$erro && $_SERVER['REQUEST_METHOD'] === 'POST'): ?>
            <p class="resumo">
                Exibindo pares de <strong>1</strong> até <strong><?= (int) $max ?></strong>
                (total: <?= count($pares) ?>).
            </p>

            <ul class="lista-pares">
                <?php foreach ($pares as $n): ?>
                    <li><?= $n ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</body>

</html>