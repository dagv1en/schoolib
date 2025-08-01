<?php
session_start();
require 'config.php';

// Проверка авторизации
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

$id = $_GET['id'] ?? 0;

// Получаем статью
$stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
$stmt->execute([$id]);
$article = $stmt->fetch();

if (!$article) {
    die("Статья не найдена");
}

// Обработка обновления
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE articles SET title = ?, author = ?, content = ? WHERE id = ?");
    $stmt->execute([
        $_POST['title'], 
        $_POST['author'], 
        $_POST['content'],
        $id
    ]);
    
    header("Location: admin_panel.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Редактировать статью</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="admin_panel.php">← Назад</a>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Редактировать статью</h2>
        
        <form method="POST">
            <div class="mb-3">
                <input type="text" name="title" class="form-control" 
                       value="<?= htmlspecialchars($article['title']) ?>" required>
            </div>
            <div class="mb-3">
                <input type="text" name="author" class="form-control" 
                       value="<?= htmlspecialchars($article['author']) ?>" required>
            </div>
            <div class="mb-3">
                <textarea name="content" class="form-control" rows="6" required><?= 
                    htmlspecialchars($article['content']) 
                ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Сохранить</button>
        </form>
    </div>
</body>
</html>