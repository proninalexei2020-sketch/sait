<?php
require_once 'includes/db.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Узнайте больше о нашем юридическом блоге и его авторе. Опыт, квалификация и сфера практики.">
    <title>О нас — Блог юриста</title>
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
        .profile {
            display: flex;
            align-items: center;
            margin-bottom: 40px;
        }
        .profile img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 30px;
            border: 3px solid #3498db;
        }
        .profile-info h2 {
            color: #2c3e50;
            margin-bottom: 10px;
        }
        .profile-info p {
            margin-bottom: 15px;
            line-height: 1.8;
        }
        .cta-button {
            display: inline-block;
            background-color: #27ae60;
            color: white;
            padding: 15px 30px;
            border-radius: 4px;
            text-decoration: none;
            font-weight: bold;
            margin-top: 20px;
            text-align: center;
        }
        .cta-button:hover {
            background-color: #229954;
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
            .profile {
                flex-direction: column;
                text-align: center;
            }
            .profile img {
                margin-right: 0;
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
                <h1>О нашем блоге и его авторе</h1>
                <div class="profile">
                    <img src="data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='150' height='150' viewBox='0 0 150 150'><circle cx='75' cy='75' r='70' fill='%233498db'/><text x='75' y='85' font-family='Arial' font-size='20' fill='white' text-anchor='middle'>Юрист</text></svg>" alt="Фото юриста">
                    <div class="profile-info">
                        <h2>Иван Петров</h2>
                        <p><strong>Стаж работы:</strong> 10 лет</p>
                        <p><strong>Образование:</strong> Юридический факультет МГУ им. М.В. Ломоносова</p>
                        <p><strong>Специализация:</strong> Гражданское, семейное и трудовое право.</p>
                        <p>Я создал этот блог, чтобы делиться полезной информацией и помогать людям разбираться в сложных правовых вопросах. Здесь вы найдёте не только теорию, но и практические советы, основанные на реальной судебной практике.</p>
                    </div>
                </div>
                <h2>Почему стоит доверять нам?</h2>
                <ul style="margin: 20px 0 30px 40px; line-height: 2;">
                    <li>Все материалы проверяются и обновляются в соответствии с последними изменениями в законодательстве.</li>
                    <li>Мы не даём общих фраз — только конкретные решения и пошаговые инструкции.</li>
                    <li>Наша цель — не просто проинформировать, а реально помочь вам защитить свои права.</li>
                </ul>
                <a href="consultation.php" class="cta-button">Записаться на личную консультацию</a>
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