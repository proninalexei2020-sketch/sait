<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Онлайн-конструктор для создания типовых юридических документов.">
    <title>Конструктор документов — Блог юриста</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; margin: 0; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { text-align: center; color: #2c3e50; margin-bottom: 30px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #3498db; color: white; padding: 12px 24px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background: #2980b9; }
        .result { margin-top: 30px; padding: 20px; background: #e8f4fc; border-radius: 4px; }
        a { color: #3498db; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Конструктор документов</h1>
        <form id="doc-form">
            <div class="form-group">
                <label for="doc-type">Тип документа</label>
                <select id="doc-type" required>
                    <option value="">Выберите...</option>
                    <option value="claim">Исковое заявление</option>
                    <option value="complaint">Жалоба</option>
                    <option value="contract">Договор</option>
                </select>
            </div>
            <div class="form-group">
                <label for="plaintiff">ФИО истца / заявителя</label>
                <input type="text" id="plaintiff" required>
            </div>
            <div class="form-group">
                <label for="defendant">ФИО ответчика</label>
                <input type="text" id="defendant" required>
            </div>
            <div class="form-group">
                <label for="amount">Сумма иска (если применимо)</label>
                <input type="number" id="amount" min="0" step="100">
            </div>
            <button type="submit">Создать черновик</button>
        </form>
        <div class="result" id="result" style="display: none;">
            <h3>Ваш документ:</h3>
            <textarea id="document" rows="15" style="width: 100%; margin-top: 15px;" readonly></textarea>
            <p style="margin-top: 15px; font-size: 0.9em; color: #7f8c8d;">Это черновик. Для юридической значимости документа рекомендуем проконсультироваться со специалистом.</p>
        </div>
        <p style="margin-top: 30px; text-align: center;">
            <a href="../consultation.php">Проверить и доработать документ →</a>
        </p>
    </div>
    <script>
        document.getElementById('doc-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const type = document.getElementById('doc-type').value;
            const plaintiff = document.getElementById('plaintiff').value;
            const defendant = document.getElementById('defendant').value;
            const amount = document.getElementById('amount').value;
            let docText = "";
            switch(type) {
                case 'claim':
                    docText = `Исковое заявление
-------------------------------
Истец: ${plaintiff}
Ответчик: ${defendant}
Цена иска: ${amount} рублей

Прошу суд:
1. Взыскать с ответчика ${amount} рублей.
2. Взыскать расходы по оплате госпошлины.

Основание: ...`;
                    break;
                case 'complaint':
                    docText = `Жалоба
-------------------------------
Заявитель: ${plaintiff}
Адресат: ...

Жалоба на действия/бездействие ${defendant}.

Прошу:
1. ...
2. ...

Основание: ...`;
                    break;
                case 'contract':
                    docText = `Договор
-------------------------------
Стороны:
1. ${plaintiff}
2. ${defendant}

Предмет договора: ...

Обязанности сторон:
1. ...
2. ...

Ответственность сторон: ...`;
                    break;
            }
            document.getElementById('document').value = docText;
            document.getElementById('result').style.display = 'block';
        });
    </script>
</body>
</html>