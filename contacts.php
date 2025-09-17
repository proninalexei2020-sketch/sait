<?php
require_once 'includes/db.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Контактная информация юридического блога. Телефон, email, адрес офиса и форма для обратной связи.">
    <title>Контакты — Блог юриста</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }
        body {
            background-color: #f5f5f5;
            color: #333;
            line-height: 1.6;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }
        header {
            background-color: #2c3e50;
            color: white;
            padding: 20px 0;
        }
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        .logo {
            flex: 1;
            min-width: 200px;
        }
        .logo img {
            max-height: 60px;
        }
        .main-nav {
            flex: 2;
            display: flex;
            justify-content: center;
            margin: 15px 0;
        }
        .main-nav a {
            color: #ecf0f1;
            text-decoration: none;
            padding: 10px 15px;
            margin: 0 5px;
            border-radius: 4px;
            transition: background 0.3s;
        }
        .main-nav a:hover {
            background-color: #34495e;
        }
        .contacts {
            flex: 1;
            text-align: right;
            min-width: 200px;
        }
        .contacts a {
            color: #ecf0f1;
            text-decoration: none;
        }
        .main-content {
            display: flex;
            margin: 20px 0;
        }
        .left-menu {
            width: 250px;
            background-color: #34495e;
            border-radius: 5px;
            padding: 15px;
            margin-right: 20px;
        }
        .left-menu h3 {
            color: #ecf0f1;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #4a6278;
        }
        .categories ul, .services ul {
            list-style: none;
        }
        .categories li, .services li {
            margin-bottom: 10px;
        }
        .categories a, .services a {
            color: #bdc3c7;
            text-decoration: none;
            transition: color 0.3s;
            display: block;
            padding: 5px;
            border-radius: 3px;
        }
        .categories a:hover, .services a:hover {
            color: white;
            background-color: #4a6278;
        }
        .content {
            flex: 1;
            background-color: white;
            border-radius: 5px;
            padding: 40px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .content h1 {
            color: #2c3e50;
            margin-bottom: 30px;
            text-align: center;
        }
        .contact-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }
        .contact-card {
            flex: 1;
            min-width: 250px;
            padding: 20px;
            margin: 10px;
            background-color: #f9f9f9;
            border-radius: 8px;
            text-align: center;
        }
        .contact-card i {
            font-size: 40px;
            color: #3498db;
            margin-bottom: 15px;
        }
        .contact-card h3 {
            color: #2c3e50;
            margin-bottom: 10px;
        }
        .contact-card p {
            margin-bottom: 5px;
        }
        .contact-form h2 {
            color: #2c3e50;
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .form-group textarea {
            height: 150px;
            resize: vertical;
        }
        .submit-btn {
            background-color: #9b59b6;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        .submit-btn:hover {
            background-color: #8e44ad;
        }
        footer {
            background-color: #2c3e50;
            color: #ecf0f1;
            padding: 30px 0;
            margin-top: 40px;
        }
        .footer-content {
            display: flex;
            justify-content: space-between;
        }
        .footer-section {
            flex: 1;
            padding: 0 15px;
        }
        .footer-section h3 {
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #4a6278;
        }
        .footer-section ul {
            list-style: none;
        }
        .footer-section li {
            margin-bottom: 8px;
        }
        .footer-section a {
            color: #bdc3c7;
            text-decoration: none;
        }
        .footer-section a:hover {
            color: white;
        }
        .copyright {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #4a6278;
        }
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                text-align: center;
            }
            .logo, .contacts {
                margin-bottom: 15px;
            }
            .main-nav {
                width: 100%;
                justify-content: space-around;
                flex-wrap: wrap;
            }
            .main-content {
                flex-direction: column;
            }
            .left-menu {
                width: 100%;
                margin-right: 0;
                margin-bottom: 20px;
            }
            .contact-info {
                flex-direction: column;
            }
            .contact-card {
                margin-bottom: 20px;
            }
            .footer-content {
                flex-direction: column;
            }
            .footer-section {
                margin-bottom: 20px;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <img src="#" alt="Логотип блога юриста" id="logo-placeholder">
                    <script>
                        document.getElementById('logo-placeholder').src = 'data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="200" height="60" viewBox="0 0 200 60"><rect width="200" height="60" fill="%2334495e" rx="5"/><text x="100" y="35" font-family="Arial" font-size="20" fill="white" text-anchor="middle">Юридический блог</text></svg>';
                    </script>
                </div>
                <nav class="main-nav">
                    <a href="index.php">Главная</a>
                    <a href="services/">Услуги</a>
                    <a href="consultation.php">Консультация</a>
                    <a href="about.php">О нас</a>
                    <a href="contacts.php">Контакты</a>
                </nav>
                <div class="contacts">
                    <p>Телефон: +7 (XXX) XXX-XX-XX</p>
                    <p>Email: lawyer@example.com</p>
                </div>
            </div>
        </div>
    </header>
    <div class="container">
        <div class="main-content">
            <aside class="left-menu">
                <div class="categories">
                    <h3>Категории</h3>
                    <ul>
                        <li><a href="#">Гражданское право</a></li>
                        <li><a href="#">Уголовное право</a></li>
                        <li><a href="#">Семейное право</a></li>
                        <li><a href="#">Трудовое право</a></li>
                        <li><a href="#">Налоговое право</a></li>
                        <li><a href="#">Жилищное право</a></li>
                        <li><a href="#">Авторское право</a></li>
                        <li><a href="#">Арбитражные споры</a></li>
                    </ul>
                </div>
                <div class="services">
                    <h3>Сервисы</h3>
                    <ul>
                        <li><a href="services/calculator.php">Калькулятор госпошлины</a></li>
                        <li><a href="services/compensation.php">Расчёт компенсации</a></li>
                        <li><a href="services/document-builder.php">Конструктор документов</a></li>
                        <li><a href="services/check.php">Юридическая проверка</a></li>
                        <li><a href="consultation.php">Онлайн-консультация</a></li>
                    </ul>
                </div>
            </aside>
            <main class="content">
                <h1>Свяжитесь с нами</h1>
                <div class="contact-info">
                    <div class="contact-card">
                        <div>📞</div>
                        <h3>Телефон</h3>
                        <p>+7 (XXX) XXX-XX-XX</p>
                        <p>Пн-Пт: 9:00 - 18:00</p>
                    </div>
                    <div class="contact-card">
                        <div>✉️</div>
                        <h3>Email</h3>
                        <p>lawyer@example.com</p>
                        <p>Ответим в течение 24 часов</p>
                    </div>
                    <div class="contact-card">
                        <div>🏢</div>
                        <h3>Адрес</h3>
                        <p>г. Москва,</p>
                        <p>ул. Юридическая, д. 15</p>
                        <p>Офис 305</p>
                    </div>
                </div>
                <div class="contact-form">
                    <h2>Отправить сообщение</h2>
                    <form>
                        <div class="form-group">
                            <label for="name">Ваше имя</label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Ваш email</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="subject">Тема</label>
                            <input type="text" id="subject" name="subject" required>
                        </div>
                        <div class="form-group">
                            <label for="message">Сообщение</label>
                            <textarea id="message" name="message" required></textarea>
                        </div>
                        <button type="submit" class="submit-btn">Отправить</button>
                    </form>
                </div>
            </main>
        </div>
    </div>
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>О блоге</h3>
                    <p>Профессиональный юридический блог, предоставляющий актуальную информацию о законодательстве РФ и практические советы по правовым вопросам.</p>
                </div>
                <div class="footer-section">
                    <h3>Быстрые ссылки</h3>
                    <ul>
                        <li><a href="index.php">Главная</a></li>
                        <li><a href="about.php">О нас</a></li>
                        <li><a href="services/">Услуги</a></li>
                        <li><a href="contacts.php">Контакты</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Контакты</h3>
                    <p>Телефон: +7 (XXX) XXX-XX-XX</p>
                    <p>Email: lawyer@example.com</p>
                    <p>Адрес: г. Москва, ул. Юридическая, д. 15</p>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2024 Блог юриста. Все права защищены.</p>
            </div>
        </div>
    </footer>
</body>
</html>