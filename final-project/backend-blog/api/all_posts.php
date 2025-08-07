<?php

include '../connection.php';

header("Content-Type: application/json");

$result = $mysqli->query("SELECT id,title,content, user_id, 
  (SELECT name FROM users WHERE users.id = posts.user_id) AS author,
  (SELECT COUNT(*) FROM comments WHERE comments.post_id = posts.id) AS comment_count
FROM posts
ORDER BY id DESC;
");

$posts = [];
$row = $result->fetch_assoc();

while ($row) {
    $posts[] = $row;
    $row = $result->fetch_assoc();
}

echo json_encode([
    "status" => "success",
    "message" => "Got posts results successfully",
    "data" => $posts
]);