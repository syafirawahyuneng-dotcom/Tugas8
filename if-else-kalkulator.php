<?php
// if-else calculator (form style pink)

$result = null;
$error = null;
$num1 = isset($_POST['num1']) ? trim($_POST['num1']) : '';
$num2 = isset($_POST['num2']) ? trim($_POST['num2']) : '';
$op   = isset($_POST['op'])   ? $_POST['op'] : '+';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($num1 === '' || $num2 === '') {
        $error = "⚠️ Kedua angka wajib diisi.";
    } elseif (!is_numeric($num1) || !is_numeric($num2)) {
        $error = "⚠️ Input harus berupa angka.";
    } else {
        $a = (float)$num1;
        $b = (float)$num2;

        if ($op == "+") {
            $result = $a + $b;
        } elseif ($op == "-") {
            $result = $a - $b;
        } elseif ($op == "*") {
            $result = $a * $b;
        } elseif ($op == "/") {
            if ($b == 0) {
                $error = "⚠️ Tidak bisa bagi nol.";
            } else {
                $result = $a / $b;
            }
        } elseif ($op == "%") {
            if ($b == 0) {
                $error = "⚠️ Tidak bisa modulus nol.";
            } else {
                $result = fmod($a, $b);
            }
        } elseif ($op == "^") {
            $result = pow($a, $b);
        } else {
            $error = "⚠️ Operator tidak valid.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kalkulator If-Else PHP</title>
<style>
    body {
        background: #ffe6f2;
        font-family: Arial, sans-serif;
        display: flex;
        justify-content: center;
        padding: 40px;
    }
    .container {
        background: #fff0f8;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(255,0,128,.25);
        width: 400px;
    }
    h2 {
        text-align: center;
        color: #ff3399;
        margin-bottom: 20px;
    }
    label {
        display: block;
        margin-bottom: 6px;
        font-weight: bold;
        color: #cc0066;
    }
    input, select {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border: 2px solid #ffb3da;
        border-radius: 8px;
        font-size: 15px;
        background: #fff7fc;
    }
    input:focus, select:focus {
        outline: none;
        border-color: #ff3399;
        box-shadow: 0 0 5px rgba(255,51,153,.5);
    }
    .btn {
        width: 100%;
        padding: 12px;
        background: linear-gradient(135deg, #ff4da6, #ff99cc);
        color: white;
        border: none;
        border-radius: 10px;
        font-weight: bold;
        cursor: pointer;
        font-size: 16px;
    }
    .btn:hover {
        background: linear-gradient(135deg, #ff1a8c, #ff80bf);
    }
    .result {
        margin-top: 15px;
        padding: 12px;
        background: #ffe6f2;
        border: 2px dashed #ff80bf;
        border-radius: 10px;
        font-weight: bold;
        text-align: center;
        color: #cc0066;
    }
    .error {
        margin-top: 15px;
        padding: 12px;
        background: #ffe6e6;
        border: 2px dashed #ff6666;
        border-radius: 10px;
        font-weight: bold;
        text-align: center;
        color: #b30000;
    }
</style>
</head>
<body>
<div class="container">
    <h2>Kalkulator PHP (If-Else)</h2>
    <form method="post">
        <label for="num1">Angka Pertama</label>
        <input type="number" step="any" name="num1" id="num1" value="<?= htmlspecialchars($num1) ?>" required>

        <label for="op">Pilih Operator</label>
        <select name="op" id="op">
            <option value="+" <?= $op=="+"?"selected":""; ?>>Tambah (+)</option>
            <option value="-" <?= $op=="-"?"selected":""; ?>>Kurang (−)</option>
            <option value="*" <?= $op=="*"?"selected":""; ?>>Kali (×)</option>
            <option value="/" <?= $op=="/"?"selected":""; ?>>Bagi (÷)</option>
            <option value="%" <?= $op=="%"?"selected":""; ?>>Modulus (%)</option>
            <option value="^" <?= $op=="^"?"selected":""; ?>>Pangkat (^)</option>
        </select>

        <label for="num2">Angka Kedua</label>
        <input type="number" step="any" name="num2" id="num2" value="<?= htmlspecialchars($num2) ?>" required>

        <button type="submit" class="btn">Hitung</button>
    </form>

    <?php if ($error): ?>
        <div class="error"><?= $error ?></div>
    <?php elseif ($result !== null): ?>
        <div class="result">Hasil: <?= rtrim(rtrim(number_format($result, 12, '.', ''), '0'), '.') ?></div>
    <?php endif; ?>
</div>
</body>
</html>
