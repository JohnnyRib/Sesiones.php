<?php
session_start();

// 1) Inventario inicial (solo la primera vez) 
if (!isset($_SESSION["inventory"])) {
    $_SESSION["inventory"] = [
        "milk" => 0,
        "soft_drink" => 0
    ];
}

// 2) Worker guardado en sesión (se mantiene) 
if (!isset($_SESSION["worker"])) {
    $_SESSION["worker"] = "";
}

$inventory = &$_SESSION["inventory"];

$error = "";

// Valores del formulario (para mantener selección) 
$workerInput = $_POST["worker"] ?? $_SESSION["worker"] ?? "";
$product = $_POST["product"] ?? "milk";
$qtyInput = $_POST["qty"] ?? "";

// 3) Procesar acciones 
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

    if ($action === "reset") {
        // Reset SOLO limpia el formulario (inventario + worker se mantienen)
        header("Location: " . $_SERVER["PHP_SELF"]);
        exit;
    }

    // Guardar worker en sesión si se envía (aunque esté vacío)
    if (isset($_POST["worker"])) {
        $_SESSION["worker"] = trim($_POST["worker"]);
    }

    // Validar producto
    $validProducts = ["milk", "soft_drink"];
    if (!in_array($product, $validProducts, true)) {
        $error = "Producto inválido.";
    } else {
        // Validar cantidad
        if (!isset($_POST["qty"]) || $_POST["qty"] === "") {
            $error = "Introduce una cantidad.";
        } elseif (!ctype_digit($_POST["qty"])) {
            $error = "La cantidad debe ser un número entero (0 o mayor).";
        } else {
            $qty = (int)$_POST["qty"];

            if ($action === "add") {
                $inventory[$product] += $qty;
                $qtyInput = ""; // limpiar input tras acción (como en el ejemplo)
            } elseif ($action === "remove") {
                if ($qty > $inventory[$product]) {
                    $error = "Error: no puedes quitar más unidades de las que hay.";
                } else {
                    $inventory[$product] -= $qty;
                    $qtyInput = "";
                }
            }
        }
    }
}

// Para mostrar nombres bonitos 
function productLabel(string $p): string {
    return $p === "milk" ? "milk" : "soft drink";
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Exercice02</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .box { border: 2px solid #3b72ff; padding: 14px; width: 430px; }
        h2 { margin: 0 0 12px 0; }
        label { display: inline-block; width: 120px; margin-top: 8px; }
        .sectionTitle { font-weight: bold; margin-top: 14px; }
        .btns { margin-top: 10px; }
        .btns button { margin-right: 6px; }
        .error { color: #b00020; margin-top: 10px; font-weight: bold; }
        .inv { margin-top: 10px; }
    </style>
</head>
<body>

<div class="box">
    <h2>Supermarket management</h2>

    <form method="post" action="">
        <div>
            <label for="worker">Worker name:</label>
            <input type="text" name="worker" id="worker" value="<?= htmlspecialchars($workerInput) ?>">
        </div>

        <div class="sectionTitle">Choose product:</div>
        <div>
            <select name="product">
                <option value="milk" <?= ($product === "milk") ? "selected" : "" ?>>Milk</option>
                <option value="soft_drink" <?= ($product === "soft_drink") ? "selected" : "" ?>>Soft Drink</option>
            </select>
        </div>

        <div class="sectionTitle">Product quantity:</div>
        <div>
            <input type="text" name="qty" value="<?= htmlspecialchars($qtyInput) ?>">
        </div>

        <div class="btns">
            <button type="submit" name="action" value="add">add</button>
            <button type="submit" name="action" value="remove">remove</button>
            <button type="submit" name="action" value="reset">reset</button>
        </div>
    </form>

    <?php if ($error !== ""): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="sectionTitle">Inventory:</div>
    <div class="inv">
        worker: <?= htmlspecialchars($_SESSION["worker"]) ?><br>
        units <?= productLabel("milk") ?>: <?= (int)$inventory["milk"] ?><br>
        units <?= productLabel("soft_drink") ?>: <?= (int)$inventory["soft_drink"] ?>
    </div>
</div>

</body>
</html>