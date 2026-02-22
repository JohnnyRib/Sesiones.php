
<?php
session_start();

// 1. Array inicial (solo la primera vez) 
if (!isset($_SESSION["nums"])) {
    $_SESSION["nums"] = [10, 20, 30];
}

$nums = &$_SESSION["nums"]; // referencia para modificar directo
$avgMessage = "";
$errorMessage = "";

$selectedPos = $_POST["pos"] ?? "0";
$newValue = $_POST["newValue"] ?? "";

// 2) Detectar acción del formulario 
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

    if ($action === "reset") {
        // Limpia el formulario: hacemos redirect para volver en GET
        header("Location: " . $_SERVER["PHP_SELF"]);
        exit;
    }

    if ($action === "modify") {
        // Validaciones
        if (!isset($_POST["pos"]) || !in_array($_POST["pos"], ["0", "1", "2"], true)) {
            $errorMessage = "Posición inválida.";
        } elseif (!isset($_POST["newValue"]) || $_POST["newValue"] === "") {
            $errorMessage = "Introduce un nuevo valor.";
        } elseif (!is_numeric($_POST["newValue"])) {
            $errorMessage = "El nuevo valor debe ser numérico.";
        } else {
            $pos = (int)$_POST["pos"];
            $value = (float)$_POST["newValue"];
            $nums[$pos] = $value;

            // Limpio el input después de modificar (como en la imagen)
            $newValue = "";
        }
    }

    if ($action === "average") {
        $avg = array_sum($nums) / count($nums);
        $avgMessage = "Average: " . number_format($avg, 2);
    }
}

// 3) Mostrar array como texto 
$currentArray = implode(", ", array_map(function ($n) {
    // Para que 40.0 se vea como 40 (más bonito)
    return (floor($n) == $n) ? (string)(int)$n : (string)$n;
}, $nums));
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Exercice01</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .box { border: 2px solid #3b72ff; padding: 14px; width: 420px; }
        h2 { margin: 0 0 12px 0; }
        label { display: inline-block; width: 120px; margin-top: 8px; }
        input, select { margin-top: 8px; }
        .btns { margin-top: 10px; }
        .btns button { margin-right: 6px; }
        .error { color: #b00020; margin-top: 10px; }
        .avg { margin-top: 10px; font-weight: bold; }
        .current { margin-top: 10px; }
    </style>
</head>
<body>

<div class="box">
    <h2>Modify array saved in session</h2>
    <br>
    <form method="post" action="">
        <div>
            <label for="pos">Position to modify:</label>
            <select name="pos" id="pos">
                <option value="0" <?= ($selectedPos === "0") ? "selected" : "" ?>>0</option>
                <option value="1" <?= ($selectedPos === "1") ? "selected" : "" ?>>1</option>
                <option value="2" <?= ($selectedPos === "2") ? "selected" : "" ?>>2</option>
            </select>
        </div>
        <br>
        <div>
            <label for="newValue">New value:</label>
            <input type="text" name="newValue" id="newValue" value="<?= htmlspecialchars($newValue) ?>">
        </div>
        <br>
        <div class="btns">
            <button type="submit" name="action" value="modify">Modify</button>
            <button type="submit" name="action" value="average">Average</button>
            <button type="submit" name="action" value="reset">Reset</button>
        </div>
    </form>

    <?php if ($errorMessage !== ""): ?>
        <div class="error"><?= htmlspecialchars($errorMessage) ?></div>
    <?php endif; ?>

    <div class="current">Current array: <?= htmlspecialchars($currentArray) ?></div>

    <?php if ($avgMessage !== ""): ?>
        <div class="avg"><?= htmlspecialchars($avgMessage) ?></div>
    <?php endif; ?>
</div>

</body>
</html>