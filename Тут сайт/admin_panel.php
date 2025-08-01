<?php
session_start();
require 'config.php';

// Простейшая проверка авторизации
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

// Обработка добавления статьи
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['title'])) {
    $stmt = $pdo->prepare("INSERT INTO articles (title, author, content) VALUES (?, ?, ?)");
    $stmt->execute([
        $_POST['title'], 
        $_POST['author'], 
        $_POST['content']
    ]);
    
    // Перенаправляем чтобы избежать повторной отправки формы
    header("Location: admin_panel.php");
    exit();
}

// Обработка удаления статьи
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM articles WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: admin_panel.php");
    exit();
}

// Получаем все статьи
$articles = $pdo->query("SELECT * FROM articles ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Админ-панель</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .article-card {
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 15px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Админ-панель</a>
            <div>
                <a href="logout.php" class="btn btn-danger">Выйти</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Управление статьями</h2>
        
        <!-- Форма добавления статьи -->
        <div class="card mb-4">
            <div class="card-header">Добавить новую статью</div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <input type="text" name="title" class="form-control" placeholder="Заголовок" required>
                    </div>
                    <div class="mb-3">
                        <input type="text" name="author" class="form-control" placeholder="Автор" required>
                    </div>
                    <div class="mb-3">
                        <textarea name="content" class="form-control" rows="4" placeholder="Текст статьи" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Добавить</button>
                </form>
            </div>
        </div>
        
        <!-- Список статей -->
        <div class="articles-list">
            <?php foreach ($articles as $article): ?>
            <div class="article-card">
                <h3><?= htmlspecialchars($article['title']) ?></h3>
                <p><strong>Автор:</strong> <?= htmlspecialchars($article['author']) ?></p>
                <p><strong>Дата:</strong> <?= $article['created_at'] ?></p>
                <div><?= nl2br(htmlspecialchars($article['content'])) ?></div>
                <div class="mt-2">
                    <a href="edit_article.php?id=<?= $article['id'] ?>" class="btn btn-sm btn-warning">Редактировать</a>
                    <a href="admin_panel.php?delete=<?= $article['id'] ?>" class="btn btn-sm btn-danger" 
                       onclick="return confirm('Удалить эту статью?')">Удалить</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>