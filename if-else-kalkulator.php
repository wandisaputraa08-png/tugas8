<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Kalkulator if-else</title>
    <style>
        /* Styling keren dan modern */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: rgba(255, 255, 255, 0.1);
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.3);
            width: 320px;
            text-align: center;
        }
        h1 {
            margin-bottom: 20px;
            font-weight: 700;
            text-shadow: 1px 1px 4px rgba(0,0,0,0.4);
        }
        input[type="number"], select {
            width: 100%;
            padding: 12px 10px;
            margin: 12px 0;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
        }
        button {
            background: #2575fc;
            border: none;
            padding: 12px 20px;
            width: 100%;
            border-radius: 8px;
            font-size: 1.1rem;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        button:hover {
            background: #6a11cb;
        }
        .result {
            margin-top: 20px;
            font-size: 1.3rem;
            font-weight: 600;
            padding: 12px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 10px;
            box-shadow: inset 0 0 10px rgba(255,255,255,0.2);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Kalkulator if-else</h1>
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

            if ($operator == "+") {
                $hasil = $angka1 + $angka2;
            } else if ($operator == "-") {
                $hasil = $angka1 - $angka2;
            } else if ($operator == "*") {
                $hasil = $angka1 * $angka2;
            } else if ($operator == "/") {
                if ($angka2 == 0) {
                    echo "<div class='result' style='color:#ff6b6b;'>Error: Pembagian dengan nol tidak diperbolehkan!</div>";
                } else {
                    $hasil = $angka1 / $angka2;
                }
            } else if ($operator == "%") {
                if ($angka2 == 0) {
                    echo "<div class='result' style='color:#ff6b6b;'>Error: Modulus dengan nol tidak diperbolehkan!</div>";
                } else {
                    $hasil = $angka1 % $angka2;
                }
            } else {
                echo "<div class='result' style='color:#ff6b6b;'>Operator tidak valid!</div>";
            }

            if ($hasil !== null) {
                echo "<div class='result'>Hasil: <strong>" . $hasil . "</strong></div>";
            }
        }
        ?>
    </div>
</body>
</html>
