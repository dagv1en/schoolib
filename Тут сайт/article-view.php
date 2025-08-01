<?php
require 'session_init.php';
require 'config.php';
$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
$stmt->execute([$id]);
$article = $stmt->fetch();

if (!$article) {
    header("HTTP/1.0 404 Not Found");
    exit('Статья не найдена');
}
?>
<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($article['title']) ?></title>
    <link rel="stylesheet" href="article.css">
</head>
<body>
    <!-- Хедер сайта -->
    
    <article class="article-content">
        <h1><?= htmlspecialchars($article['title']) ?></h1>
        <p class="author">Автор: <?= htmlspecialchars($article['author']) ?></p>
        <div><?= nl2br(htmlspecialchars($article['content'])) ?></div>
    </article>
</body>
</html>