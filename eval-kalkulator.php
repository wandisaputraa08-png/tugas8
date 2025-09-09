<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kalkulator Eval</title>
  <style>
    body {
      background: #1e1e2f;
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .calculator {
      background: #2a2a3d;
      padding: 20px;
      border-radius: 15px;
      box-shadow: 0 0 15px rgba(255, 255, 255, 0.1);
      width: 320px;
      position: relative;
    }

    h2 {
      text-align: center;
      color: #f7ca18;
      user-select: none;
    }

    .display {
      background: #000;
      color: #0f0;
      font-size: 24px;
      padding: 15px;
      border-radius: 10px;
      text-align: right;
      margin-bottom: 15px;
      min-height: 40px;
      overflow-x: auto;
      user-select: text;
      font-family: monospace;
    }

    .buttons {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 10px;
    }

    .buttons button {
      padding: 20px;
      font-size: 18px;
      background: #333;
      color: #fff;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      transition: background 0.2s;
      position: relative;
      overflow: hidden;
      user-select: none;
    }

    .buttons button:hover {
      background: #555;
    }

    .buttons button:active {
      animation: lightning 0.2s ease-in-out;
      box-shadow: 0 0 20px #f7ca18;
    }

    @keyframes lightning {
      0% {
        box-shadow: 0 0 30px #f7ca18;
      }
      100% {
        box-shadow: none;
      }
    }

    .footer {
      text-align: center;
      color: #999;
      margin-top: 10px;
      font-size: 12px;
      user-select: none;
    }
  </style>
</head>
<body>
  <div class="calculator" tabindex="0">
    <h2>⚡ Kalkulator Eval</h2>
    <form method="post" id="calcForm">
      <div class="display" id="display"><?php echo isset($_POST['display']) ? htmlspecialchars($_POST['display']) : ''; ?></div>
      <input type="hidden" name="display" id="hiddenDisplay" value="<?php echo isset($_POST['display']) ? htmlspecialchars($_POST['display']) : ''; ?>">
      <div class="buttons">
        <?php
        $buttons = [
          '7','8','9','/',
          '4','5','6','*',
          '1','2','3','-',
          '0','.','=','+',
          '(',')','C','⌫'  // Tambahkan tombol backspace ⌫
        ];
        foreach ($buttons as $btn) {
          echo "<button type='submit' name='btn' value='".htmlspecialchars($btn)."'>".htmlspecialchars($btn)."</button>";
        }
        ?>
      </div>
    </form>
    <div class="footer">Hati-hati menggunakan <code>eval()</code> — Bisa pakai keyboard juga!</div>
  </div>

<script>
  // Tambah event listener keyboard support
  document.querySelector('.calculator').addEventListener('keydown', function(e) {
    // Tombol yang diterima
    const allowedKeys = '0123456789+-*/().';

    // Mapping tombol keyboard ke tombol kalkulator
    if (allowedKeys.includes(e.key)) {
      e.preventDefault();
      clickButton(e.key);
    } else if (e.key === 'Enter' || e.key === '=') {
      e.preventDefault();
      clickButton('=');
    } else if (e.key === 'Backspace') {
      e.preventDefault();
      clickButton('⌫');
    } else if (e.key.toLowerCase() === 'c') {
      e.preventDefault();
      clickButton('C');
    }
  });

  // Fungsi klik tombol kalkulator (simulasikan klik tombol)
  function clickButton(value) {
    const buttons = document.querySelectorAll('.buttons button');
    for (const btn of buttons) {
      if (btn.value === value) {
        btn.click();
        break;
      }
    }
  }
</script>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btn'])) {
    $input = $_POST['btn'];
    $current = $_POST['display'] ?? '';

    if ($input === 'C') {
        $current = '';
    } elseif ($input === '⌫') {  // Backspace hapus 1 karakter
        $current = mb_substr($current, 0, mb_strlen($current) - 1);
    } elseif ($input === '=') {
        if (preg_match('/^[0-9+\-*\/().\s]+$/', $current)) {
            try {
                $evalResult = eval("return {$current};");
                if ($evalResult === false || $evalResult === null) {
                    $current = "Error";
                } else {
                    $current = $evalResult;
                }
            } catch (Throwable $e) {
                $current = "Error";
            }
        } else {
            $current = "Error";
        }
    } else {
        $current .= $input;
    }

    // Update tampilan hasil
    echo "<script>
      document.getElementById('display').innerText = '".htmlspecialchars($current, ENT_QUOTES)."';
      document.getElementById('hiddenDisplay').value = '".htmlspecialchars($current, ENT_QUOTES)."';
    </script>";
}
?>
</body>
</html>
