<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

require_once __DIR__ . '/Database.php';

$name       = trim($_POST['name']       ?? '');
$phone      = trim($_POST['phone']      ?? '');
$age        = intval($_POST['age']      ?? 0);
$gender     = trim($_POST['gender']     ?? '');
$location   = trim($_POST['location']   ?? '');
$occupation = trim($_POST['occupation'] ?? '');
$is_virgin  = isset($_POST['is_virgin']) ? 1 : 0;

if (!$name || !$phone || !$age || !$gender || !$location) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Please fill in all required fields.']);
    exit;
}

if ($age < 18 || $age > 100) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Please enter a valid age (18–100).']);
    exit;
}

try {
    $db = Database::getInstance()->getConnection();

    $db->exec("CREATE TABLE IF NOT EXISTS registrants (
        id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name        VARCHAR(255)  NOT NULL,
        phone       VARCHAR(50)   NOT NULL,
        age         TINYINT       NOT NULL,
        gender      VARCHAR(10)   NOT NULL,
        location    VARCHAR(255)  NOT NULL,
        occupation  VARCHAR(255)  DEFAULT NULL,
        is_virgin   TINYINT(1)    NOT NULL DEFAULT 0,
        created_at  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $stmt = $db->prepare(
        "INSERT INTO registrants (name, phone, age, gender, location, occupation, is_virgin)
         VALUES (?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->execute([$name, $phone, $age, $gender, $location, $occupation ?: null, $is_virgin]);

    echo json_encode(['success' => true, 'message' => 'Registration successful.']);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'A server error occurred. Please try again.']);
}
