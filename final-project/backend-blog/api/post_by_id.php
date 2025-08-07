<?php

include '../connection.php';

header("Content-Type: application/json");

 
$data = json_decode(file_get_contents("php://input"), true);

 
if (!isset($data["id"])) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Post ID is required"
    ]);
    exit;
}

$postId = intval($data["id"]);

$postResult = $mysqli->query("SELECT id, title, content, user_id FROM posts WHERE id = $postId");
$post = $postResult->fetch_assoc();

if (!$post) {
    http_response_code(404);
    echo json_encode([
        "status" => "error",
        "message" => "Post not found"
    ]);
    exit;
}

$commentsResult = $mysqli->query("SELECT id, content, user_id 
    FROM comments 
    WHERE post_id = $postId 
    ORDER BY id DESC 
    LIMIT 15
    
");

$comments = [];
while ($comment = $commentsResult->fetch_assoc()) {
    $comments[] = $comment;
}


$post['comments'] = $comments;

 
echo json_encode([
    "status" => "success",
    "message" => "Post fetched successfully",
    "data" => $post
]);
