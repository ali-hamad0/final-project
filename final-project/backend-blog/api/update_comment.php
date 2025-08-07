<?php

include '../connection.php';

header("Content-Type: application/json");
 
$data = json_decode(file_get_contents("php://input"), true);
 
if (!isset($data["id"])) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Comment ID is required"
    ]);
    exit;
}

if (!isset($data["content"])) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Updated content is required"
    ]);
    exit;
}

$commentId = intval($data["id"]);
$updatedContent = $mysqli->real_escape_string($data["content"]);
 
$statement = $mysqli->prepare("UPDATE comments SET content = ? WHERE id = ?");
$statement->bind_param("si", $updatedContent, $commentId);
$statement->execute();
 
if ($statement->affected_rows > 0) {
    echo json_encode([
        "status" => "success",
        "message" => "Comment updated successfully"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "No comment updated. Either it doesn't exist or content is the same."
    ]);
}