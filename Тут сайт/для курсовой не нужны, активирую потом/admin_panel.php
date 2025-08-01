<?php
session_start();
require 'config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

// Добавление статьи
if ($_POST && isset($_POST['title'])) {
    $stmt = $pdo->prepare("INSERT INTO articles (title, author, content) VALUES (?,?,?)");
    $stmt->execute([$_POST['title'], $_POST['author'], $_POST['content']]);
}

// Удаление статьи
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM articles WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
}

$articles = $pdo->query("SELECT * FROM articles")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Админ-панель</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <h1>Управление статьями</h1>
    
    <!-- Форма добавления -->
    <form method="POST">
        <input type="text" name="title" placeholder="Заголовок" required>
        <input type="text" name="author" placeholder="Автор" required>
        <textarea name="content" placeholder="Текст статьи" rows="10" required></textarea>
        <button type="submit">Добавить</button>
    </form>

    <!-- Список статей -->
    <table>
        <tr>
            <th>ID</th>
            <th>Заголовок</th>
            <th>Автор</th>
            <th>Действия</th>
        </tr>
        <?php foreach ($articles as $article): ?>
        <tr>
            <td><?= $article['id'] ?></td>
            <td><?= htmlspecialchars($article['title']) ?></td>
            <td><?= htmlspecialchars($article['author']) ?></td>
            <td>
                <a href="edit_article.php?id=<?= $article['id'] ?>">✏️</a>
                <a href="?delete=<?= $article['id'] ?>" onclick="return confirm('Удалить?')">❌</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>