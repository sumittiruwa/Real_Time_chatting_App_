<?php
session_start();
include '../Connection/db.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

$sender_id   = (int)($data['sender_id']   ?? 0);
$receiver_id = (int)($data['receiver_id'] ?? 0);
$message     = trim($data['message']      ?? '');

if (!$sender_id || !$receiver_id || !$message) {
    echo json_encode(['success' => false]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message, created_at) VALUES (?, ?, ?, NOW())");
$stmt->bind_param("iis", $sender_id, $receiver_id, $message);
$stmt->execute();

echo json_encode(['success' => true]);