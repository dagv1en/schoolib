<?php
// session_init.php
$cookieParams = [
    'lifetime' => 86400,
    'path' => '/',
    'domain' => $_SERVER['HTTP_HOST'],
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off',
    'httponly' => true,
    'samesite' => 'Lax'
];

session_set_cookie_params($cookieParams);
session_start();
?>