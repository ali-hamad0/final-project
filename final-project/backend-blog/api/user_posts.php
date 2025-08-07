<?php

include '../connection.php';

header("Content-Type: application/json");

 
$data = json_decode(file_get_contents("php://input"), true);

 
if (!isset($data["user_id"])) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "User ID is required"
    ]);
    exit;
}

$userId = intval($data["user_id"]);

 
$result = $mysqli->query("
    SELECT id, title, content 
    FROM posts 
    WHERE user_id = $userId 
    ORDER BY id DESC 
    LIMIT 10
");

$posts = [];
while ($row = $result->fetch_assoc()) {
    $posts[] = $row;
}

 echo json_encode([
    "status" => "success",
    "message" => "User posts fetched successfully",
    "data" => $posts
]);
