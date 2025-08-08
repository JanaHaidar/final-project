<?php

require_once __DIR__ . '/../connection.php';

$body = json_decode(file_get_contents('php://input'), true);
if (!isset($body['id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing post id']);
    exit;
}

$post_id = (int)$body['id'];

$stmt = $mysqli->prepare("DELETE FROM posts WHERE id = ?");
$stmt->bind_param('i', $post_id);
$stmt->execute();

if ($stmt->affected_rows === 0) {
    http_response_code(404);
    echo json_encode(['error' => 'Post not found']);
    exit;
}

echo json_encode(['success' => true]);