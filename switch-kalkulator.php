<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Kalkulator Switch</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(120deg, #2980b9, #6dd5fa, #ffffff);
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #333;
        }
        .calculator {
            background: #fff;
            padding: 30px 40px;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
            width: 350px;
            text-align: center;
        }
        h1 {
            margin-bottom: 25px;
            color: #2980b9;
            font-weight: 700;
            text-shadow: 1px 1px 3px #a2d2ff;
        }
        input[type=number], select {
            width: 100%;
            padding: 12px 15px;
            margin: 15px 0;
            border-radius: 10px;
            border: 2px solid #2980b9;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }
        input[type=number]:focus, select:focus {
            outline: none;
            border-color: #6dd5fa;
            box-shadow: 0 0 8px #6dd5fa;
        }
        button {
            background: #2980b9;
            color: white;
            border: none;
            padding: 14px 0;
            width: 100%;
            font-size: 1.2rem;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 700;
            margin-top: 10px;
            transition: background 0.3s ease;
        }
        button:hover {
            background: #6dd5fa;
            color: #2980b9;
            box-shadow: 0 0 12px #6dd5fa;
        }
        .result {
            margin-top: 25px;
            font-size: 1.4rem;
            font-weight: 600;
            padding: 15px;
            background: #f0f8ff;
            border-radius: 15px;
            color: #2980b9;
            box-shadow: inset 0 0 12px #6dd5fa;
        }
        .error {
            color: #e74c3c;
            background: #fceaea;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="calculator">
        <h1>Kalkulator Switch</h1>
        <form method="post" action="">
            <input type="number" name="angka1" placeholder="Masukkan angka pertama" required step="any" />
            <select name="operator" required>
                <option value="" disabled selected>Pilih operasi</option>
                <option value="+">Tambah (+)</option>
                <option value="-">Kurang (-)</option>
                <option value="*">Kali (*)</option>
                <option value="/">Bagi (/)</option>
                <option value="%">Modulus (%)</option>
            </select>
            <input type="number" name="angka2" placeholder="Masukkan angka kedua" required step="any" />
            <button type="submit" name="hitung">Hitung</button>
        </form>

        <?php
        if (isset($_POST['hitung'])) {
            $angka1 = $_POST['angka1'];
            $angka2 = $_POST['angka2'];
            $operator = $_POST['operator'];
            $hasil = null;
            $error = "";

            switch ($operator) {
                case '+':
                    $hasil = $angka1 + $angka2;
                    break;
                case '-':
                    $hasil = $angka1 - $angka2;
                    break;
                case '*':
                    $hasil = $angka1 * $angka2;
                    break;
                case '/':
                    if ($angka2 == 0) {
                        $error = "Error: Pembagian dengan nol tidak diperbolehkan!";
                    } else {
                        $hasil = $angka1 / $angka2;
                    }
                    break;
                case '%':
                    if ($angka2 == 0) {
                        $error = "Error: Modulus dengan nol tidak diperbolehkan!";
                    } else {
                        $hasil = $angka1 % $angka2;
                    }
                    break;
                default:
                    $error = "Operator tidak valid!";
                    break;
            }

            if ($error) {
                echo "<div class='error'>$error</div>";
            } else {
                echo "<div class='result'>Hasil: <strong>$hasil</strong></div>";
            }
        }
        ?>
    </div>
</body>
</html>