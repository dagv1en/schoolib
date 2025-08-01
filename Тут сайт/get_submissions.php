<?php
require 'session_init.php';
require 'config.php';
require __DIR__ . '/config.php'; // Добавьте __DIR__ для корректного пути// Проверьте путь к файлу!

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

try {
    if (!isset($pdo)) {
        throw new Exception("PDO объект не инициализирован");
    }

    $stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
    $applications = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($applications);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Ошибка базы данных: ' . $e->getMessage()]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>