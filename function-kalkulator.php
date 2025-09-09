<?php
$result = null;
$error  = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = $_POST['a'] ?? '';
    $b = $_POST['b'] ?? '';
    $op = $_POST['op'] ?? '';

    if ($a === '' || $b === '') {
        $error = 'Angka tidak boleh kosong.';
    } elseif (!is_numeric($a) || !is_numeric($b)) {
        $error = 'Input harus berupa angka yang valid.';
    } else {
        $x = (float)$a;
        $y = (float)$b;

        if ($op === 'tambah') {
            $result = $x + $y;
        } elseif ($op === 'kurang') {
            $result = $x - $y;
        } elseif ($op === 'kali') {
            $result = $x * $y;
        } elseif ($op === 'bagi') {
            if ($y == 0.0) {
                $error = 'Pembagian dengan nol tidak diperbolehkan.';
            } else {
                $result = $x / $y;
            }
        } else {
            $error = 'Operator tidak dikenali.';
        }
    }
}

function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Kalkulator PHP Pink</title>
<style>
    :root { font-family: system-ui, sans-serif; }
    body { background:#ffeef6; margin:0; display:grid; place-items:center; min-height:100vh; }
    .card { background:#fff; max-width:420px; width:92%; padding:20px 22px; border-radius:16px;
            box-shadow:0 8px 24px rgba(255,105,180,.25); border:2px solid #ffb6d9; }
    h1 { font-size:1.2rem; margin:0 0 14px; color:#d63384; }
    label { display:block; font-size:.9rem; margin:10px 0 6px; color:#a61e4d; }
    input, select { width:100%; padding:10px 12px; border:1px solid #ffb6d9; border-radius:10px; font-size:1rem; }
    .row { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
    .actions { margin-top:14px; display:flex; gap:10px; }
    button { padding:10px 14px; border:0; border-radius:10px; font-weight:600; cursor:pointer; }
    .primary { background:#ff66a3; color:#fff; }
    .ghost { background:#ffd6e7; color:#a61e4d; }
    .result, .error { margin-top:14px; padding:10px 12px; border-radius:10px; font-weight:600; }
    .result { background:#fff0f6; color:#a61e4d; border:1px solid #ffb6d9; }
    .error  { background:#fff5f7; color:#d63384; border:1px solid #ff99c8; }
    footer { margin-top:10px; font-size:.78rem; color:#d63384; text-align:center; }
</style>
</head>
<body>
    <form class="card" method="post" action="">
        <h1>💖 Kalkulator Pink 💖</h1>

        <div class="row">
            <div>
                <label for="a">Angka pertama</label>
                <input id="a" name="a" type="text" inputmode="decimal" value="<?=h($_POST['a'] ?? '')?>">
            </div>
            <div>
                <label for="b">Angka kedua</label>
                <input id="b" name="b" type="text" inputmode="decimal" value="<?=h($_POST['b'] ?? '')?>">
            </div>
        </div>

        <label for="op">Operasi</label>
        <select id="op" name="op">
            <?php
            $opsi = [
                'tambah' => 'Tambah (+)',
                'kurang' => 'Kurang (−)',
                'kali'   => 'Kali (×)',
                'bagi'   => 'Bagi (÷)'
            ];
            $selected = $_POST['op'] ?? 'tambah';
            foreach ($opsi as $val => $label) {
                $sel = $selected === $val ? 'selected' : '';
                echo "<option value='".h($val)."' $sel>".h($label)."</option>";
            }
            ?>
        </select>

        <div class="actions">
            <button class="primary" type="submit">Hitung</button>
            <button class="ghost" type="reset" onclick="location.href=location.pathname">Reset</button>
        </div>

        <?php if ($error): ?>
            <div class="error">❌ <?=h($error)?></div>
        <?php elseif ($result !== null): ?>
            <div class="result">✅ Hasil: <strong><?=h($result)?></strong></div>
        <?php endif; ?>

        <footer>Dengan cinta 💕 menggunakan if–else di PHP</footer>
    </form>
</body>
</html>