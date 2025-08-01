<?php
require 'session_init.php';
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $required = ['fullname', 'city', 'phone', 'education', 'skills', 'desired_skills'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            echo json_encode(['success' => false, 'error' => "Поле $field обязательно для заполнения"]);
            exit;
        }
    }
    $fullname = htmlspecialchars($data['fullname']);
    $city = htmlspecialchars($data['city']);
    $phone = htmlspecialchars($data['phone']);
    $education = htmlspecialchars($data['education']);
    $skills = htmlspecialchars($data['skills']);
    $desired_skills = htmlspecialchars($data['desired_skills']);
    
    try {
        $stmt = $pdo->prepare("INSERT INTO users 
            (fullname, city, phone, education, skills, desired_skills) 
            VALUES (?, ?, ?, ?, ?, ?)");
            
        $stmt->execute([
            $fullname, 
            $city, 
            $phone, 
            $education, 
            $skills, 
            $desired_skills
        ]);
        
        echo json_encode(['success' => true]);
    } catch (PDOException $e) {
        error_log("Database error: " . $e->getMessage());
        echo json_encode(['success' => false, 'error' => 'Ошибка сохранения данных']);
    }
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Метод не разрешён']);
}
?>