<?php
require_once 'config.php';

$result = $conn->query("SELECT id, username, message, DATE_FORMAT(created_at, '%H:%i:%s') AS time FROM messages ");
$messages = [];
while ($row = $result->fetch_assoc()) {
    $messages[] = $row;
}
echo json_encode($messages);
?>