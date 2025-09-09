<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kalkulator Array Map</title>
  <style>
    body {
      background: #2e3b4e;
      font-family: 'Segoe UI', sans-serif;
      color: #fff;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      height: 100vh;
      padding-top: 50px;
    }
    .container {
      background: #3f4c6b;
      padding: 30px;
      border-radius: 12px;
      width: 400px;
      box-shadow: 0 0 20px rgba(0,0,0,0.3);
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #f7ca18;
    }
    label {
      display: block;
      margin: 10px 0 5px;
    }
    input, select {
      width: 100%;
      padding: 10px;
      border-radius: 6px;
      border: none;
      font-size: 16px;
    }
    button {
      margin-top: 20px;
      width: 100%;
      padding: 12px;
      background: #f7ca18;
      color: #333;
      font-weight: bold;
      font-size: 16px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      transition: background 0.3s;
    }
    button:hover {
      background: #e0b50c;
    }
    .result {
      margin-top: 20px;
      padding: 15px;
      background: #2b3a59;
      border-radius: 8px;
      font-size: 16px;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>🔢 Kalkulator Array Map</h2>
    <form method="post">
      <label>Array 1 (pisahkan dengan koma):</label>
      <input type="text" name="array1" required placeholder="Contoh: 1,2,3">

      <label>Array 2 (pisahkan dengan koma):</label>
      <input type="text" name="array2" required placeholder="Contoh: 4,5,6">

      <label>Operasi:</label>
      <select name="operator">
        <option value="tambah">Tambah (+)</option>
        <option value="kurang">Kurang (-)</option>
        <option value="kali">Kali (×)</option>
        <option value="bagi">Bagi (/)</option>
      </select>

      <button type="submit">Hitung</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Ambil input dan ubah ke array angka
        $array1 = array_map('floatval', explode(',', $_POST['array1']));
        $array2 = array_map('floatval', explode(',', $_POST['array2']));
        $operator = $_POST['operator'];

        if (count($array1) !== count($array2)) {
            echo "<div class='result'>⚠️ Jumlah elemen di kedua array harus sama.</div>";
        } else {
            switch ($operator) {
                case 'tambah':
                    $hasil = array_map(function($a, $b) { return $a + $b; }, $array1, $array2);
                    $op = '+';
                    break;
                case 'kurang':
                    $hasil = array_map(function($a, $b) { return $a - $b; }, $array1, $array2);
                    $op = '-';
                    break;
                case 'kali':
                    $hasil = array_map(function($a, $b) { return $a * $b; }, $array1, $array2);
                    $op = '×';
                    break;
                case 'bagi':
                    $hasil = array_map(function($a, $b) { return $b != 0 ? $a / $b : '∞'; }, $array1, $array2);
                    $op = '÷';
                    break;
                default:
                    $hasil = [];
                    $op = '';
            }

            echo "<div class='result'><strong>Hasil:</strong><br>";
            for ($i = 0; $i < count($hasil); $i++) {
                echo "{$array1[$i]} $op {$array2[$i]} = {$hasil[$i]}<br>";
            }
            echo "</div>";
        }
    }
    ?>
  </div>
</body>
</html>
