<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Function</title>
    <style>
        body {
            background: #111;
            color: #eee;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .calculator {
            background: #222;
            border-radius: 10px;
            box-shadow: 0 0 15px #0ff, 0 0 50px #0ff inset;
            padding: 20px;
            width: 300px;
            box-sizing: border-box;
            position: relative;
            overflow: hidden;
        }
        .display {
            background: #000;
            color: #0ff;
            font-size: 2rem;
            text-align: right;
            padding: 10px;
            border-radius: 6px;
            box-shadow: inset 0 0 10px #0ff;
            margin-bottom: 15px;
            user-select: none;
            min-height: 50px;
        }
        .buttons {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
        }
        button {
            background: #111;
            border: none;
            border-radius: 6px;
            color: #0ff;
            font-size: 1.5rem;
            padding: 15px 0;
            cursor: pointer;
            box-shadow: 0 0 10px #0ff;
            transition: background 0.3s ease, box-shadow 0.3s ease;
        }
        button:hover {
            background: #0ff;
            color: #000;
            box-shadow: 0 0 20px #0ff, 0 0 40px #0ff inset;
        }
        button.operator {
            color: #ff4081;
            box-shadow: 0 0 10px #ff4081;
        }
        button.operator:hover {
            background: #ff4081;
            color: #fff;
            box-shadow: 0 0 20px #ff4081, 0 0 40px #ff4081 inset;
        }

        /* Lightning effect */
        @keyframes lightning {
            0%, 100% {
                box-shadow: 0 0 5px #0ff;
                background: #111;
            }
            50% {
                box-shadow: 0 0 20px #0ff, 0 0 40px #0ff inset;
                background: #0ff;
                color: #000;
            }
        }

        .lightning {
            animation: lightning 1.5s infinite;
        }

        /* Random flicker */
        @keyframes flicker {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
            80% { opacity: 0.9; }
        }
        .lightning-flicker {
            animation: flicker 0.3s infinite;
        }
    </style>
</head>
<body>
    <div class="calculator lightning-flicker" id="calculator">
        <div class="display" id="display">0</div>
        <div class="buttons">
            <button onclick="clearDisplay()">C</button>
            <button onclick="appendOperator('/') " class="operator">÷</button>
            <button onclick="appendOperator('*')" class="operator">×</button>
            <button onclick="appendOperator('-')" class="operator">−</button>

            <button onclick="appendNumber('7')">7</button>
            <button onclick="appendNumber('8')">8</button>
            <button onclick="appendNumber('9')">9</button>
            <button onclick="appendOperator('+')" class="operator">+</button>

            <button onclick="appendNumber('4')">4</button>
            <button onclick="appendNumber('5')">5</button>
            <button onclick="appendNumber('6')">6</button>
            <button onclick="calculate()" style="grid-row: span 2; background: #0ff; color:#000; font-weight: bold;">=</button>

            <button onclick="appendNumber('1')">1</button>
            <button onclick="appendNumber('2')">2</button>
            <button onclick="appendNumber('3')">3</button>

            <button onclick="appendNumber('0')" style="grid-column: span 2;">0</button>
            <button onclick="appendNumber('.')">.</button>
        </div>
    </div>

    <script>
        let display = document.getElementById('display');
        let currentInput = '0';
        let lastIsOperator = false;

        function updateDisplay() {
            display.textContent = currentInput;
        }

        function appendNumber(num) {
            if (currentInput === '0' && num !== '.') {
                currentInput = num;
            } else if (num === '.' && currentInput.includes('.')) {
                // prevent multiple decimals in a number segment
                return;
            } else {
                currentInput += num;
            }
            lastIsOperator = false;
            updateDisplay();
        }

        function appendOperator(op) {
            if (lastIsOperator) {
                // replace last operator
                currentInput = currentInput.slice(0, -1) + op;
            } else {
                currentInput += op;
            }
            lastIsOperator = true;
            updateDisplay();
        }

        function clearDisplay() {
            currentInput = '0';
            lastIsOperator = false;
            updateDisplay();
        }

        function calculate() {
            try {
                // Ganti simbol kali dan bagi ke js
                let expression = currentInput.replace(/×/g, '*').replace(/÷/g, '/').replace(/−/g, '-');
                // Hapus operator di akhir kalau ada
                if (/[+\-*/.]$/.test(expression)) {
                    expression = expression.slice(0, -1);
                }
                let result = Function('"use strict";return (' + expression + ')')();
                currentInput = result.toString();
                lastIsOperator = false;
                updateDisplay();
            } catch (e) {
                currentInput = "Error";
                updateDisplay();
                setTimeout(clearDisplay, 1500);
            }
        }
    </script>
</body>
</html>
