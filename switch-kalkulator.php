<?php
// switch-calculator.php — Simple PHP Switch Calculator (Pink Theme)
// Save this as switch-calculator.php and run via a local server (e.g., XAMPP, Laragon, php -S localhost:8000)

// Initialize
$result = null;
$error = null;
$num1 = isset($_POST['num1']) ? trim($_POST['num1']) : '';
$num2 = isset($_POST['num2']) ? trim($_POST['num2']) : '';
$op   = isset($_POST['op'])   ? $_POST['op'] : '+';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validation
    if ($num1 === '' || $num2 === '') {
        $error = 'Kedua angka wajib diisi.';
    } elseif (!is_numeric($num1) || !is_numeric($num2)) {
        $error = 'Input harus berupa angka yang valid.';
    } else {
        $a = (float)$num1;
        $b = (float)$num2;
        switch ($op) {
            case '+':
                $result = $a + $b;
                break;
            case '-':
                $result = $a - $b;
                break;
            case '*':
                $result = $a * $b;
                break;
            case '/':
                if ($b == 0.0) {
                    $error = 'Tidak bisa membagi dengan nol.';
                } else {
                    $result = $a / $b;
                }
                break;
            case '%':
                if ($b == 0.0) {
                    $error = 'Modulus dengan nol tidak valid.';
                } else {
                    $result = fmod($a, $b);
                }
                break;
            case '^':
                $result = pow($a, $b);
                break;
            default:
                $error = 'Operator tidak dikenal.';
        }
    }
}
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Kalkulator PHP (switch) — Pink</title>
  <style>
    :root{
      --pink:#ff4da6; /* utama */
      --pink-2:#ff77c4; /* aksen */
      --bg:#fff0f6; /* latar lembut */
      --text:#2b2b2b;
      --card:#ffffff;
      --shadow:0 10px 25px rgba(255,77,166,.25);
      --radius:18px;
    }
    *{box-sizing:border-box}
    body{
      margin:0; font-family:Inter, ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, "Apple Color Emoji","Segoe UI Emoji";
      color:var(--text); background:
        radial-gradient(1200px 800px at 80% -10%, #ffd1ea 0%, transparent 60%),
        radial-gradient(1200px 800px at -10% 110%, #ffc2e3 0%, transparent 60%),
        var(--bg);
      min-height:100vh; display:flex; align-items:center; justify-content:center; padding:32px;
    }
    .card{
      background:var(--card); border-radius:var(--radius); box-shadow:var(--shadow);
      width:100%; max-width:680px; overflow:hidden;
    }
    .header{
      padding:28px 28px 18px; background:linear-gradient(135deg, var(--pink), var(--pink-2)); color:white;
    }
    .title{ margin:0; font-size:28px; letter-spacing:.3px; }
    .subtitle{ margin:8px 0 0; opacity:.95 }

    form{ padding:24px; display:grid; gap:18px; grid-template-columns:1fr; }
    .row{ display:grid; gap:14px; grid-template-columns:1fr; }
    @media(min-width:680px){ .row{ grid-template-columns:1fr auto 1fr; align-items:end; } }

    label{ font-size:14px; font-weight:600; margin-bottom:6px; display:block; }
    input[type=number], select{
      width:100%; padding:14px 16px; border:2px solid #ffd1ea; border-radius:12px; outline:none;
      transition:.2s border-color, .2s box-shadow; font-size:16px; background:#fff7fc;
    }
    input[type=number]:focus, select:focus{ border-color:var(--pink); box-shadow:0 0 0 6px rgba(255,77,166,.12); }

    .btn{
      padding:14px 18px; border:none; border-radius:12px; font-weight:700; cursor:pointer; font-size:16px;
      color:white; background:linear-gradient(135deg, var(--pink), var(--pink-2)); box-shadow:var(--shadow);
      transition:transform .08s ease-in-out, filter .2s ease-in-out;
    }
    .btn:hover{ filter:saturate(1.05) brightness(1.03) }
    .btn:active{ transform:translateY(1px) }

    .result, .error{
      padding:14px 16px; border-radius:12px; font-weight:600; 
    }
    .result{ background:#fff1f8; border:2px dashed #ff8ccf; }
    .error{ background:#fff0f0; border:2px dashed #ff6b6b; color:#b00020; }

    .footer{ padding:16px 24px; font-size:12px; color:#7a7a7a; border-top:1px dashed #ffd1ea; background:#fff8fc; }
    .hint{opacity:.9}
    .op-demo{ display:inline-block; margin-left:6px; padding:4px 8px; border-radius:999px; background:#ffe3f2; border:1px solid #ffd1ea; font-size:12px; }
  </style>
</head>
<body>
  <div class="card">
    <div class="header">
      <h1 class="title">Kalkulator PHP (switch)</h1>
      <p class="subtitle">Tema pink, manis & responsif ✨</p>
    </div>

    <form method="post" action="">
      <div class="row">
        <div>
          <label for="num1">Angka 1</label>
          <input id="num1" name="num1" type="number" step="any" placeholder="contoh: 12.5" value="<?= htmlspecialchars($num1) ?>" required>
        </div>

        <div>
          <label for="op">Operator <span class="op-demo">+, −, ×, ÷, %, ^</span></label>
          <select id="op" name="op">
            <option value="+" <?= $op==='+'?'selected':''; ?>>Tambah (+)</option>
            <option value="-" <?= $op==='-'?'selected':''; ?>>Kurang (−)</option>
            <option value="*" <?= $op==='*'?'selected':''; ?>>Kali (×)</option>
            <option value="/" <?= $op==='/'?'selected':''; ?>>Bagi (÷)</option>
            <option value="%" <?= $op==='%'?'selected':''; ?>>Modulus (%)</option>
            <option value="^" <?= $op==='^'?'selected':''; ?>>Pangkat (^)</option>
          </select>
        </div>

        <div>
          <label for="num2">Angka 2</label>
          <input id="num2" name="num2" type="number" step="any" placeholder="contoh: 3" value="<?= htmlspecialchars($num2) ?>" required>
        </div>
      </div>

      <div style="display:flex; gap:12px; align-items:center; flex-wrap:wrap;">
        <button class="btn" type="submit">Hitung</button>
        <a class="btn" href="?reset=1" style="text-decoration:none; display:inline-block; text-align:center;">Reset</a>
      </div>

      <?php if(isset($_GET['reset'])){ $num1=''; $num2=''; $op='+'; $result=null; $error=null; } ?>

      <div>
        <?php if ($error): ?>
          <div class="error">⚠️ <?= htmlspecialchars($error) ?></div>
        <?php elseif ($result !== null): ?>
          <div class="result">✅ Hasil: <strong><?= rtrim(rtrim(number_format($result, 12, '.', ''), '0'), '.') ?></strong></div>
        <?php endif; ?>
      </div>
    </form>

    <div class="footer">
      <div class="hint">Tips: gunakan <code>^</code> untuk pangkat (misal 2 ^ 3 = 8). Validasi pembagian & modulus dengan nol sudah dijaga.</div>
    </div>
  </div>
</body>
</html>
