<?php
session_start();

if (!isset($_SESSION['display'])) {
    $_SESSION['display'] = '0';
    $_SESSION['num1'] = null;
    $_SESSION['operator'] = null;
    $_SESSION['reset'] = false;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $btn = $_POST['btn'];
    $display = $_SESSION['display'];
    $num1 = $_SESSION['num1'];
    $operator = $_SESSION['operator'];
    $reset = $_SESSION['reset'];

    if (is_numeric($btn) || $btn === '.') {
        if ($reset) {
            $display = $btn === '.' ? '0.' : $btn;
            $_SESSION['reset'] = false;
        } else {
            if ($btn === '.' && str_contains($display, '.')) {
                // ignore
            } else {
                $display = ($display === '0' && $btn !== '.') ? $btn : $display . $btn;
            }
        }
    } elseif (in_array($btn, ['+', '-', '*', '/'])) {
        $_SESSION['num1'] = floatval($display);
        $_SESSION['operator'] = $btn;
        $_SESSION['reset'] = true;
    } elseif ($btn === '=') {
        if ($operator !== null && $num1 !== null) {
            $num2 = floatval($display);
            switch ($operator) {
                case '+': $result = $num1 + $num2; break;
                case '-': $result = $num1 - $num2; break;
                case '*': $result = $num1 * $num2; break;
                case '/': $result = $num2 != 0 ? $num1 / $num2 : 'Erreur'; break;
            }
            $display = is_numeric($result) && floor($result) == $result ? intval($result) : $result;
            $_SESSION['num1'] = null;
            $_SESSION['operator'] = null;
            $_SESSION['reset'] = true;
        }
    } elseif ($btn === 'C') {
        $display = '0';
        $_SESSION['num1'] = null;
        $_SESSION['operator'] = null;
        $_SESSION['reset'] = false;
    } elseif ($btn === '⌫') {
        $display = strlen($display) > 1 ? substr($display, 0, -1) : '0';
    }

    $_SESSION['display'] = strval($display);
}

$display = $_SESSION['display'];
$operator = $_SESSION['operator'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Calculatrice</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: #f0f2f5;
        }

        .calculator {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            overflow: hidden;
            width: 280px;
        }

        .display {
            background: #222;
            color: white;
            text-align: right;
            padding: 15px 20px;
        }

        .display .sub {
            color: #aaa;
            font-size: 13px;
            height: 18px;
        }

        .display .main {
            font-size: 36px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 0;
            border: 1px solid #ddd;
        }

        td button {
            width: 100%;
            padding: 18px 0;
            font-size: 18px;
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: background 0.15s;
        }

        .btn-num {
            background: #f9f9f9;
            color: #333;
        }
        .btn-num:hover { background: #e8e8e8; }

        .btn-op {
            background: #ff9500;
            color: white;
        }
        .btn-op:hover { background: #e68600; }

        .btn-fn {
            background: #d4d4d4;
            color: #333;
        }
        .btn-fn:hover { background: #c0c0c0; }

        .btn-eq {
            background: #ff9500;
            color: white;
        }
        .btn-eq:hover { background: #e68600; }
    </style>
</head>
<body>

<div class="calculator">

    <div class="display">
        <div class="sub">
            <?= $_SESSION['num1'] !== null ? htmlspecialchars($_SESSION['num1'] . ' ' . $operator) : '&nbsp;' ?>
        </div>
        <div class="main"><?= htmlspecialchars($display) ?></div>
    </div>

    <form method="POST">
        <table>
            <tr>
                <td><button type="submit" name="btn" value="C"   class="btn-fn">C</button></td>
                <td><button type="submit" name="btn" value="⌫"  class="btn-fn">⌫</button></td>
                <td><button type="submit" name="btn" value="%"   class="btn-fn">%</button></td>
                <td><button type="submit" name="btn" value="/"   class="btn-op">÷</button></td>
            </tr>
            <tr>
                <td><button type="submit" name="btn" value="7"   class="btn-num">7</button></td>
                <td><button type="submit" name="btn" value="8"   class="btn-num">8</button></td>
                <td><button type="submit" name="btn" value="9"   class="btn-num">9</button></td>
                <td><button type="submit" name="btn" value="*"   class="btn-op">×</button></td>
            </tr>
            <tr>
                <td><button type="submit" name="btn" value="4"   class="btn-num">4</button></td>
                <td><button type="submit" name="btn" value="5"   class="btn-num">5</button></td>
                <td><button type="submit" name="btn" value="6"   class="btn-num">6</button></td>
                <td><button type="submit" name="btn" value="-"   class="btn-op">−</button></td>
            </tr>
            <tr>
                <td><button type="submit" name="btn" value="1"   class="btn-num">1</button></td>
                <td><button type="submit" name="btn" value="2"   class="btn-num">2</button></td>
                <td><button type="submit" name="btn" value="3"   class="btn-num">3</button></td>
                <td><button type="submit" name="btn" value="+"   class="btn-op">+</button></td>
            </tr>
            <tr>
                <td colspan="2"><button type="submit" name="btn" value="0"   class="btn-num">0</button></td>
                <td><button type="submit" name="btn" value="."   class="btn-num">.</button></td>
                <td><button type="submit" name="btn" value="="   class="btn-eq">=</button></td>
            </tr>
        </table>
    </form>

</div>

</body>
</html>