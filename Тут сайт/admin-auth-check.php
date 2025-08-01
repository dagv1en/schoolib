<?php
require 'session_init.php';
require 'config.php';

if (!isset($_SESSION['admin'])) {
    http_response_code(403);
    exit();
}

echo json_encode(['authenticated' => true]);
?>