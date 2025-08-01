<?php
require 'config.php';

try {
    $stmt = $pdo->query("
        SELECT 
            id,
            fullname,
            city,
            phone,
            education,
            skills,
            desired_skills,
            status,
            DATE_FORMAT(created_at, '%d.%m.%Y %H:%i') as formatted_date
        FROM users
        ORDER BY created_at DESC
    ");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Ошибка при загрузке данных: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админ-панель</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>
    <h1>Заявки пользователей</h1>
    
    <?php if (!empty($users)): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>ФИО</th>
                    <th>Город</th>
                    <th>Телефон</th>
                    <th>Образование</th>
                    <th>Навыки</th>
                    <th>Хочет изучить</th>
                    <th>Статус</th>
                    <th>Дата подачи</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= $user['id'] ?></td>
                    <td><?= htmlspecialchars($user['fullname']) ?></td>
                    <td><?= htmlspecialchars($user['city']) ?></td>
                    <td><?= htmlspecialchars($user['phone']) ?></td>
                    <td><?= htmlspecialchars($user['education']) ?></td>
                    <td><?= htmlspecialchars($user['skills']) ?></td>
                    <td><?= htmlspecialchars($user['desired_skills']) ?></td>
                    <td><?= htmlspecialchars($user['status']) ?></td>
                    <td><?= $user['formatted_date'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Нет заявок</p>
    <?php endif; ?>
</body>
</html>