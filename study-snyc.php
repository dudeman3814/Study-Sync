<?php
require_once __DIR__ . '/includes/user_data.php';

header('Content-Type: application/json; charset=utf-8');
session_start();

$userId = $_SESSION['user_id'] ?? null;
if (!is_string($userId)) {
    http_response_code(401);
    echo json_encode(['error' => 'Authentication required.']);
    exit;
}

try {
    $data = loadUserData($userId);
    echo json_encode(
        ['theme' => $data['theme'], 'tasks' => $data['tasks']],
        JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
    );
} catch (InvalidArgumentException | RuntimeException | JsonException $error) {
    error_log($error->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Unable to load user data.']);
}
