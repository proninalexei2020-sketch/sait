<?php require_once '../includes/db.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Бесплатный онлайн-калькулятор для расчёта государственной пошлины.">
    <title>Калькулятор госпошлины — Блог юриста</title>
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
        <h1>Калькулятор госпошлины</h1>
        <form id="calc-form">
            <div class="form-group">
                <label for="type">Тип заявления</label>
                <select id="type" required>
                    <option value="">Выберите...</option>
                    <option value="property">Имущественный иск</option>
                    <option value="non-property">Неимущественный иск</option>
                    <option value="divorce">Расторжение брака</option>
                </select>
            </div>
            <div class="form-group" id="price-group" style="display: none;">
                <label for="price">Цена иска (₽)</label>
                <input type="number" id="price" min="0" step="100">
            </div>
            <button type="submit">Рассчитать</button>
        </form>
        <div class="result" id="result" style="display: none;">
            Размер госпошлины: <span id="fee">0</span> ₽
        </div>
        <p style="margin-top: 30px; text-align: center;">
            <a href="../consultation.php">Нужна помощь с расчётом? Запишитесь на консультацию →</a>
        </p>
    </div>
    <script>
        document.getElementById('type').addEventListener('change', function() {
            const priceGroup = document.getElementById('price-group');
            if (this.value === 'property') {
                priceGroup.style.display = 'block';
            } else {
                priceGroup.style.display = 'none';
            }
        });
        document.getElementById('calc-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const type = document.getElementById('type').value;
            const price = parseFloat(document.getElementById('price').value) || 0;
            let fee = 0;
            switch(type) {
                case 'property':
                    if (price <= 20000) fee = 400;
                    else if (price <= 100000) fee = 800 + (price - 20000) * 0.03;
                    else if (price <= 200000) fee = 3200 + (price - 100000) * 0.02;
                    else if (price <= 1000000) fee = 5200 + (price - 200000) * 0.01;
                    else fee = 13200 + (price - 1000000) * 0.005;
                    if (fee > 60000) fee = 60000;
                    break;
                case 'non-property':
                    fee = 300;
                    break;
                case 'divorce':
                    fee = 650;
                    break;
            }
            document.getElementById('fee').textContent = Math.ceil(fee);
            document.getElementById('result').style.display = 'block';
        });
    </script>
</body>
</html>