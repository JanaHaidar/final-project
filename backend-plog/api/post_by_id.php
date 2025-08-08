<?php
require_once __DIR__ . '/../connection.php';

$body = json_decode(file_get_contents('php://input'), true);
if (!isset($body['id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing post id']);
    exit;
}

$post_id = (int)$body['id'];

$stmt = $mysqli->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->bind_param('i', $post_id);
$stmt->execute();
$post_result = $stmt->get_result();
$post = $post_result->fetch_assoc();

if (!$post) {
    http_response_code(404);
    echo json_encode(['error' => 'Post not found']);
    exit;
}

// Latest 15 comments
$stmt = $mysqli->prepare("
    SELECT id, content, user_id, created_at
    FROM comments
    WHERE post_id = ?
    ORDER BY created_at DESC
    LIMIT 15
");
$stmt->bind_param('i', $post_id);
$stmt->execute();
$comments_result = $stmt->get_result();
$comments = $comments_result->fetch_all(MYSQLI_ASSOC);

echo json_encode(['post' => $post, 'comments' => $comments]);