<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header('Location: index.php');
    exit;
}
require_once '../includes/db.php';

// Получаем список всех постов для навигации
$all_posts = $pdo->query("SELECT id, title, created_at FROM posts ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);

$post = null;
if ($_GET['id']) {
    $stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $post = $stmt->fetch(PDO::FETCH_ASSOC);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $content = $_POST['content']; // Принимаем HTML как есть
    $category = $_POST['category'] ?: 'Без категории';
    $status = $_POST['status'] ?: 'published';
    
    if ($_GET['id']) {
        $stmt = $pdo->prepare("UPDATE posts SET title = ?, content = ?, category = ?, status = ? WHERE id = ?");
        $stmt->execute([$title, $content, $category, $status, $_GET['id']]);
        $redirect_id = $_GET['id'];
    } else {
        $stmt = $pdo->prepare("INSERT INTO posts (title, content, category, status) VALUES (?, ?, ?, ?)");
        $stmt->execute([$title, $content, $category, $status]);
        $redirect_id = $pdo->lastInsertId();
    }
    
    header('Location: edit.php?id=' . $redirect_id);
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= $_GET['id'] ? 'Редактировать пост' : 'Добавить новый пост' ?></title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 0; 
            padding: 20px; 
            background: #f5f5f5; 
        }
        .container { 
            max-width: 1200px; 
            margin: 0 auto; 
            background: white; 
            padding: 30px; 
            border-radius: 8px; 
            box-shadow: 0 0 10px rgba(0,0,0,0.1); 
            display: flex;
            gap: 30px;
        }
        .posts-list {
            width: 300px;
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            height: fit-content;
        }
        .posts-list h3 {
            margin-bottom: 20px;
            color: #2c3e50;
            padding-bottom: 10px;
            border-bottom: 2px solid #3498db;
        }
        .post-item {
            padding: 12px;
            margin-bottom: 10px;
            background: white;
            border-radius: 5px;
            border-left: 3px solid #3498db;
            cursor: pointer;
            transition: all 0.2s;
        }
        .post-item:hover {
            background: #e8f4fc;
            transform: translateX(5px);
        }
        .post-item.active {
            background: #d4edda;
            border-left-color: #28a745;
            font-weight: bold;
        }
        .post-date {
            font-size: 0.8em;
            color: #7f8c8d;
            margin-top: 5px;
        }
        .editor-area {
            flex: 1;
        }
        h1 { 
            text-align: center; 
            color: #2c3e50; 
            margin-bottom: 30px;
        }
        input[type="text"], select { 
            width: 100%; 
            padding: 12px; 
            margin: 10px 0; 
            border: 1px solid #ddd; 
            border-radius: 4px; 
            font-size: 16px;
        }
        button { 
            padding: 12px 24px; 
            background: #3498db; 
            color: white; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer; 
            margin-right: 10px; 
            font-size: 16px;
            transition: background 0.3s;
        }
        button:hover { 
            background: #2980b9; 
        }
        a { 
            color: #3498db; 
            text-decoration: none; 
        }
        .toolbar { 
            display: flex; 
            gap: 8px; 
            margin: 20px 0; 
            flex-wrap: wrap; 
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #e9ecef;
        }
        .toolbar button { 
            padding: 8px 16px; 
            font-size: 14px;
            background: #6c757d;
        }
        .toolbar button:hover {
            background: #5a6268;
        }
        textarea { 
            width: 100%; 
            height: 500px; 
            padding: 15px; 
            border: 1px solid #ddd; 
            border-radius: 4px; 
            resize: vertical; 
            font-size: 16px;
            font-family: Arial, sans-serif;
            line-height: 1.5;
        }
        .upload-area { 
            margin: 20px 0; 
            padding: 20px; 
            border: 2px dashed #3498db; 
            border-radius: 8px; 
            text-align: center; 
            cursor: pointer; 
            transition: background 0.3s; 
            background: #e8f4fc;
        }
        .upload-area:hover { 
            background: #d0ebf9; 
        }
        .upload-area input[type="file"] { 
            display: none; 
        }
        .upload-area label { 
            display: block; 
            color: #3498db; 
            font-weight: bold; 
            font-size: 18px;
            margin-bottom: 10px;
        }
        .upload-area p {
            color: #7f8c8d;
            font-size: 14px;
        }
        .actions {
            margin-top: 30px;
            display: flex;
            gap: 15px;
            justify-content: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Список всех постов -->
        <div class="posts-list">
            <h3>Все статьи</h3>
            <?php foreach ($all_posts as $p): ?>
            <div class="post-item <?= ($post && $post['id'] == $p['id']) ? 'active' : '' ?>" 
                 onclick="location.href='edit.php?id=<?= $p['id'] ?>'">
                <?= htmlspecialchars(substr($p['title'], 0, 50)) ?><?= strlen($p['title']) > 50 ? '...' : '' ?>
                <div class="post-date"><?= date('d.m.Y', strtotime($p['created_at'])) ?></div>
            </div>
            <?php endforeach; ?>
            <div style="margin-top: 20px; text-align: center;">
                <a href="edit.php" style="display: inline-block; padding: 10px 20px; background: #28a745; color: white; text-decoration: none; border-radius: 4px;">+ Новая статья</a>
            </div>
        </div>

        <!-- Редактор -->
        <div class="editor-area">
            <h1><?= $_GET['id'] ? 'Редактировать пост' : 'Добавить новый пост' ?></h1>
            <form method="POST">
                <input type="text" name="title" placeholder="Заголовок статьи" value="<?= htmlspecialchars($post['title'] ?? '') ?>" required>
                
                <select name="category">
                    <option value="">Выберите категорию</option>
                    <option value="Гражданское право" <?= ($post['category'] ?? '') == 'Гражданское право' ? 'selected' : '' ?>>Гражданское право</option>
                    <option value="Уголовное право" <?= ($post['category'] ?? '') == 'Уголовное право' ? 'selected' : '' ?>>Уголовное право</option>
                    <option value="Семейное право" <?= ($post['category'] ?? '') == 'Семейное право' ? 'selected' : '' ?>>Семейное право</option>
                    <option value="Трудовое право" <?= ($post['category'] ?? '') == 'Трудовое право' ? 'selected' : '' ?>>Трудовое право</option>
                    <option value="Налоговое право" <?= ($post['category'] ?? '') == 'Налоговое право' ? 'selected' : '' ?>>Налоговое право</option>
                    <option value="Жилищное право" <?= ($post['category'] ?? '') == 'Жилищное право' ? 'selected' : '' ?>>Жилищное право</option>
                    <option value="Авторское право" <?= ($post['category'] ?? '') == 'Авторское право' ? 'selected' : '' ?>>Авторское право</option>
                    <option value="Арбитражные споры" <?= ($post['category'] ?? '') == 'Арбитражные споры' ? 'selected' : '' ?>>Арбитражные споры</option>
                </select>
                
                <select name="status">
                    <option value="published" <?= ($post['status'] ?? 'published') == 'published' ? 'selected' : '' ?>>Опубликовано</option>
                    <option value="draft" <?= ($post['status'] ?? 'published') == 'draft' ? 'selected' : '' ?>>Черновик</option>
                </select>
                
                <div class="toolbar">
                    <button type="button" onclick="formatText('bold')"><b>B</b></button>
                    <button type="button" onclick="formatText('italic')"><i>I</i></button>
                    <button type="button" onclick="formatText('underline')"><u>U</u></button>
                    <button type="button" onclick="formatText('h2')">H2</button>
                    <button type="button" onclick="formatText('h3')">H3</button>
                    <button type="button" onclick="createLink()">🔗 Ссылка</button>
                    <button type="button" onclick="insertImage()">🖼 Изображение</button>
                    <button type="button" onclick="toggleSource()"><> Исходный код</button>
                </div>
                
                <div class="upload-area" onclick="document.getElementById('image-upload').click()">
                    <label>📎 Загрузить изображение</label>
                    <p>Нажмите для выбора файла с компьютера</p>
                    <input type="file" id="image-upload" name="image" accept="image/*" onchange="uploadImage(this)">
                </div>
                
                <textarea name="content" id="content" rows="10"><?= htmlspecialchars($post['content'] ?? '') ?></textarea>
                
                <div class="actions">
                    <button type="submit">💾 Сохранить</button>
                    <a href="../index.php" class="button" style="padding: 12px 24px; background: #6c757d; color: white; text-decoration: none; border-radius: 4px;">← Посмотреть сайт</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        const textarea = document.getElementById('content');
        
        function formatText(command) {
            if (command === 'h2' || command === 'h3') {
                const tag = command;
                const selection = window.getSelection().toString();
                if (selection) {
                    insertAtCursor(`<${tag}>${selection}</${tag}>`);
                } else {
                    insertAtCursor(`<${tag}></${tag}>`);
                }
            } else {
                document.execCommand(command, false, null);
            }
        }
        
        function createLink() {
            const url = prompt('Введите URL:');
            if (url) {
                const text = window.getSelection().toString() || 'Текст ссылки';
                document.execCommand('insertHTML', false, `<a href="${url}" target="_blank">${text}</a>`);
            }
        }
        
        function insertImage() {
            const url = prompt('Введите URL изображения:');
            if (url) {
                document.execCommand('insertHTML', false, `<img src="${url}" alt="Изображение" style="max-width: 100%; height: auto; margin: 20px 0; border-radius: 8px;">`);
            }
        }
        
        function toggleSource() {
            const isSource = textarea.getAttribute('data-source') === 'true';
            if (isSource) {
                textarea.removeAttribute('data-source');
                textarea.style.height = '500px';
            } else {
                textarea.setAttribute('data-source', 'true');
                textarea.style.height = 'auto';
            }
        }
        
        function insertAtCursor(text) {
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const value = textarea.value;
            textarea.value = value.substring(0, start) + text + value.substring(end);
            textarea.focus();
            textarea.selectionStart = textarea.selectionEnd = start + text.length;
        }
        
        async function uploadImage(input) {
            const file = input.files[0];
            if (!file) return;
            
            const formData = new FormData();
            formData.append('image', file);
            
            try {
                const response = await fetch('upload.php', {
                    method: 'POST',
                    body: formData
                });
                
                if (!response.ok) throw new Error('Ошибка сервера');
                
                const url = await response.text();
                if (url) {
                    insertAtCursor(`<img src="${url}" alt="Загруженное изображение" style="max-width: 100%; height: auto; margin: 20px 0; border-radius: 8px;">`);
                } else {
                    alert('Ошибка: сервер не вернул URL изображения.');
                }
            } catch (error) {
                alert('Ошибка загрузки изображения: ' + error.message);
            }
        }
    </script>
</body>
</html>