<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Калькулятор для расчёта компенсации за задержку зарплаты или отпускных.">
    <title>Расчёт компенсации — Блог юриста</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; margin: 0; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { text-align: center; color: #2c3e50; margin-bottom: 30px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #3498db; color: white; padding: 12px 24px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background: #2980b9; }
        .result { margin-top: 30px; padding: 20px; background: #e8f4fc; border-radius: 4px; text-align: center; font-size: 1.2em; font-weight: bold; }
        a { color: #3498db; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Расчёт компенсации за задержку</h1>
        <form id="calc-form">
            <div class="form-group">
                <label for="sum">Сумма долга (₽)</label>
                <input type="number" id="sum" min="0" step="100" required>
            </div>
            <div class="form-group">
                <label for="days">Количество дней задержки</label>
                <input type="number" id="days" min="1" required>
            </div>
            <div class="form-group">
                <label for="rate">Ключевая ставка ЦБ (%)</label>
                <input type="number" id="rate" min="0" step="0.1" value="16" required>
            </div>
            <button type="submit">Рассчитать</button>
        </form>
        <div class="result" id="result" style="display: none;">
            Размер компенсации: <span id="compensation">0</span> ₽
        </div>
        <p style="margin-top: 30px; text-align: center;">
            <a href="../consultation.php">Нужна помощь? Запишитесь на консультацию →</a>
        </p>
    </div>
    <script>
        document.getElementById('calc-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const sum = parseFloat(document.getElementById('sum').value);
            const days = parseInt(document.getElementById('days').value);
            const rate = parseFloat(document.getElementById('rate').value);
            const compensation = (sum * rate / 100) / 365 * days;
            document.getElementById('compensation').textContent = compensation.toFixed(2);
            document.getElementById('result').style.display = 'block';
        });
    </script>
</body>
</html>