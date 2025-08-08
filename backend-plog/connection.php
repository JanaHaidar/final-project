<?php
header('Content-Type: application/json');

$host = 'localhost';
$user = 'root';
$pass = 'password';
$dbname = 'blog_db';

$mysqli = new mysqli($host, $user, $pass, $dbname);
if ($mysqli->connect_error) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed: ' . $mysqli->connect_error]);
    exit;
}