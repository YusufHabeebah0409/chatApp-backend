<?php
require_once 'config.php';

$data = json_decode(file_get_contents("php://input"), true);
if (!isset($data['username']) || !isset($data['message'])) {
    echo json_encode(["status" => "No data provided yet"]);
    exit;
}

$username = $conn->real_escape_string($data['username']);
$message = $conn->real_escape_string($data['message']);

$smt = $conn->prepare("INSERT INTO messages (username, message) VALUES (?, ?)");
$smt->bind_param("ss", $username, $message);
$smt->execute();

echo json_encode(["status" => "Message sent successfully"]);
?>