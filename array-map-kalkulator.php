<?php
// Kalkulator PHP dengan array_map (tampilan tabel pink)
$result = null;
$error = null;
$num1 = $_POST['num1'] ?? '';
$num2 = $_POST['num2'] ?? '';
$op   = $_POST['op'] ?? '+';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($num1 === '' || $num2 === '') {
        $error = "⚠️ Harap isi kedua angka.";
    } elseif (!is_numeric($num1) || !is_numeric($num2)) {
        $error = "⚠️ Input harus berupa angka.";
    } else {
        $a = (float)$num1;
        $b = (float)$num2;

        // daftar operasi
        $ops = [
            "+" => fn($x,$y) => $x + $y,
            "-" => fn($x,$y) => $x - $y,
            "*" => fn($x,$y) => $x * $y,
            "/" => fn($x,$y) => $y == 0 ? "⚠️ Bagi nol" : $x / $y,
            "%" => fn($x,$y) => $y == 0 ? "⚠️ Modulus nol" : fmod($x,$y),
            "^" => fn($x,$y) => pow($x,$y),
        ];

        if (isset($ops[$op])) {
            $result = array_map(fn($f) => $f($a,$b), [$ops[$op]])[0];
        } else {
            $error = "⚠️ Operator tidak dikenal.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kalkulator Array Map PHP</title>
<style>
    body {
        background: #ffe6f2;
        font-family: Arial, sans-serif;
        display: flex;
        justify-content: center;
        padding: 50px;
    }
    .container {
        background: #fff0f8;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 8px 18px rgba(255,0,128,.25);
    }
    h2 {
        text-align: center;
        color: #ff3399;
        margin-bottom: 20px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    td {
        padding: 10px;
        vertical-align: middle;
    }
    input, select {
        width: 100%;
        padding: 10px;
        border: 2px solid #ffb3da;
        border-radius: 8px;
        font-size: 14px;
        background: #fff7fc;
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
    }
    .btn:hover {
        background: linear-gradient(135deg, #ff1a8c, #ff80bf);
    }
    .result, .error {
        margin-top: 20px;
        padding: 12px;
        text-align: center;
        font-weight: bold;
        border-radius: 10px;
    }
    .result {
        background: #ffe6f2;
        border: 2px dashed #ff80bf;
        color: #cc0066;
    }
    .error {
        background: #ffe6e6;
        border: 2px dashed #ff6666;
        color: #b30000;
    }
</style>
</head>
<body>
<div class="container">
    <h2>Kalkulator PHP (array_map)</h2>
    <form method="post">
        <table>
            <tr>
                <td><label>Angka Pertama</label></td>
                <td><input type="number" step="any" name="num1" value="<?= htmlspecialchars($num1) ?>"></td>
            </tr>
            <tr>
                <td><label>Operator</label></td>
                <td>
                    <select name="op">
                        <option value="+" <?= $op=="+"?"selected":""; ?>>+</option>
                        <option value="-" <?= $op=="-"?"selected":""; ?>>−</option>
                        <option value="*" <?= $op=="*"?"selected":""; ?>>×</option>
                        <option value="/" <?= $op=="/"?"selected":""; ?>>÷</option>
                        <option value="%" <?= $op=="%"?"selected":""; ?>>%</option>
                        <option value="^" <?= $op=="^"?"selected":""; ?>>^</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td><label>Angka Kedua</label></td>
                <td><input type="number" step="any" name="num2" value="<?= htmlspecialchars($num2) ?>"></td>
            </tr>
            <tr>
                <td colspan="2"><button type="submit" class="btn">Hitung</button></td>
            </tr>
        </table>
    </form>

    <?php if ($error): ?>
        <div class="error"><?= $error ?></div>
    <?php elseif ($result !== null): ?>
        <div class="result">Hasil: <?= is_numeric($result) ? rtrim(rtrim(number_format($result, 12, '.', ''), '0'), '.') : $result ?></div>
    <?php endif; ?>
</div>
</body>
</html>

