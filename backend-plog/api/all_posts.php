<?php
require_once __DIR__ . '/../connection.php';


$sql = "
    SELECT p.id, p.title, p.content, p.user_id, p.created_at,
        (SELECT COUNT(*) FROM comments c WHERE c.post_id = p.id) AS comment_count
    FROM posts p
    ORDER BY p.created_at DESC
";

$result = $mysqli->query($sql);

if (!$result) {
    http_response_code(500);
    echo json_encode(['error' => 'Query failed']);
    exit;
}

$posts = $result->fetch_all(MYSQLI_ASSOC);
echo json_encode(['posts' => $posts]);