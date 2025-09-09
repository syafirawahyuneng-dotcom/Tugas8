<?php
$result = "";
$expression = "";

if (isset($_POST['expression'])) {
    $expression = $_POST['expression'];

    // Validasi: hanya angka, operator, titik, spasi, dan tanda kurung
    if (preg_match('/^[0-9+\-.*\/() ]+$/', $expression)) {
        try {
            eval("\$result = $expression;");
        } catch (Throwable $e) {
            $result = "Error";
        }
    } else {
        $result = "Invalid!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Pink PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #ffe6f2;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .calculator {
            background: #ffb6c1;
            padding: 20px;
            border-radius: 20px;
            box-shadow: 0px 5px 20px rgba(0,0,0,0.2);
            width: 280px;
        }
        .display {
            width: 100%;
            padding: 15px;
            font-size: 22px;
            border: none;
            border-radius: 10px;
            margin-bottom: 15px;
            text-align: right;
            background: #fff0f5;
        }
        .btn-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
        }
        button {
            padding: 15px;
            font-size: 18px;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            background: #ff69b4;
            color: white;
            transition: 0.2s;
        }
        button:hover {
            background: #ff1493;
        }
        .equal {
            grid-column: span 2;
            background: #ff4081;
        }
        .equal:hover {
            background: #e91e63;
        }
        .clear {
            background: #f06292;
        }
        .clear:hover {
            background: #ec407a;
        }
    </style>
</head>
<body>
    <div class="calculator">
        <form method="post">
            <input type="text" name="expression" class="display" readonly value="<?= htmlspecialchars($expression) ?>">
            <div class="btn-grid">
                <button type="button" onclick="appendValue('7')">7</button>
                <button type="button" onclick="appendValue('8')">8</button>
                <button type="button" onclick="appendValue('9')">9</button>
                <button type="button" onclick="appendValue('/')">÷</button>

                <button type="button" onclick="appendValue('4')">4</button>
                <button type="button" onclick="appendValue('5')">5</button>
                <button type="button" onclick="appendValue('6')">6</button>
                <button type="button" onclick="appendValue('*')">×</button>

                <button type="button" onclick="appendValue('1')">1</button>
                <button type="button" onclick="appendValue('2')">2</button>
                <button type="button" onclick="appendValue('3')">3</button>
                <button type="button" onclick="appendValue('-')">−</button>

                <button type="button" onclick="appendValue('0')">0</button>
                <button type="button" onclick="appendValue('.')">.</button>
                <button type="button" onclick="appendValue('+')">+</button>
                <button type="submit" class="equal">=</button>

                <button type="button" onclick="appendValue('(')">(</button>
                <button type="button" onclick="appendValue(')')">)</button>
                <button type="button" class="clear" onclick="clearDisplay()">C</button>
            </div>
        </form>
        <?php if ($result !== ""): ?>
            <div style="margin-top:15px;font-size:20px;color:#880e4f;text-align:right;">
                Hasil: <?= htmlspecialchars($result) ?>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function appendValue(val) {
            let display = document.querySelector('.display');
            display.value += val;
        }
        function clearDisplay() {
            document.querySelector('.display').value = '';
        }
    </script>
</body>
</html>

