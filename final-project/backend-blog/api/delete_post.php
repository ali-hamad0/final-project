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

$mysqli->query("DELETE FROM comments WHERE post_id = $postId");

$statement = $mysqli->prepare("DELETE FROM posts WHERE id = ?");
$statement->bind_param("i", $postId);
$statement->execute();
 
if ($statement->affected_rows > 0) {
    echo json_encode([
        "status" => "success",
        "message" => "Post deleted successfully"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Post not found or already deleted"
    ]);
}