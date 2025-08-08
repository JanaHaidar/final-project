<?php

require_once __DIR__ . '/../connection.php';

$body = json_decode(file_get_contents('php://input'), true);
if (!isset($body['id']) || !isset($body['content'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing comment id or content']);
    exit;
}

$comment_id = (int)$body['id'];
$content = trim($body['content']);
if ($content === '') {
    http_response_code(400);
    echo json_encode(['error' => 'Content cannot be empty']);
    exit;
}

$stmt = $mysqli->prepare("UPDATE comments SET content = ? WHERE id = ?");
$stmt->bind_param('si', $content, $comment_id);
$stmt->execute();

if ($stmt->affected_rows === 0) {
    http_response_code(404);
    echo json_encode(['error' => 'Comment not found or no change']);
    exit;
}

echo json_encode(['success' => true]);