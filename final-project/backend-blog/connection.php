<?php

$mysqli = new mysqli("localhost", "root", "Ali.0000", "blog_db");

if ($mysqli->connect_error) {
    http_response_code(500);
    header("Content-Type: application/json");
    echo json_encode([
        "status" => "failed",
        "message" => "Failed to connect to database"
    ]);
    exit;
}