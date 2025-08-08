<?php
require_once __DIR__ . '/../connection.php';

$body = json_decode(file_get_contents('php://input'), true);
if (!isset($body['user_id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing user_id']);
    exit;
}

$user_id = (int)$body['user_id'];

$stmt = $mysqli->prepare("
    SELECT *
    FROM posts
    WHERE user_id = ?
    ORDER BY created_at DESC
    LIMIT 10
");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
$posts = $result->fetch_all(MYSQLI_ASSOC);

echo json_encode(['posts' => $posts]);