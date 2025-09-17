<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Проверка юридической чистоты документов и сделок. Онлайн-анализ рисков.">
    <title>Юридическая проверка — Блог юриста</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; margin: 0; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { text-align: center; color: #2c3e50; margin-bottom: 30px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #3498db; color: white; padding: 12px 24px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background: #2980b9; }
        .result { margin-top: 30px; padding: 20px; background: #e8f4fc; border-radius: 4px; }
        .risk { margin-bottom: 15px; padding: 10px; background: #fdf2f2; border-left: 4px solid #e74c3c; }
        .safe { margin-bottom: 15px; padding: 10px; background: #f2fdf5; border-left: 4px solid #27ae60; }
        a { color: #3498db; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Юридическая проверка</h1>
        <form id="check-form">
            <div class="form-group">
                <label for="doc-type">Тип документа / сделки</label>
                <select id="doc-type" required>
                    <option value="">Выберите...</option>
                    <option value="contract">Договор купли-продажи</option>
                    <option value="lease">Договор аренды</option>
                    <option value="loan">Договор займа</option>
                </select>
            </div>
            <div class="form-group">
                <label for="parties">Стороны сделки (кратко)</label>
                <input type="text" id="parties" placeholder="Продавец, Покупатель" required>
            </div>
            <button type="submit">Проверить риски</button>
        </form>
        <div class="result" id="result" style="display: none;">
            <h3>Результаты проверки:</h3>
            <div class="risk">
                <strong>⚠️ Риск 1:</strong> Отсутствие подписи одной из сторон делает договор недействительным.
            </div>
            <div class="risk">
                <strong>⚠️ Риск 2:</strong> Не указаны существенные условия предмета договора.
            </div>
            <div class="safe">
                <strong>✅ Безопасно:</strong> Договор содержит реквизиты сторон.
            </div>
            <p style="margin-top: 15px; font-size: 0.9em; color: #7f8c8d;">Это автоматический анализ. Для полной проверки рекомендуем проконсультироваться со специалистом.</p>
        </div>
        <p style="margin-top: 30px; text-align: center;">
            <a href="../consultation.php">Заказать полную юридическую проверку →</a>
        </p>
    </div>
</body>
</html>