<?php
session_start();
include '../Connection/db.php';

header('Content-Type: application/json');

$my_id       = (int)($_GET['my_id']       ?? 0);
$chat_with   = (int)($_GET['chat_with']   ?? 0);

if (!$my_id || !$chat_with) {
    echo json_encode([]);
    exit;
}

$stmt = $conn->prepare("
    SELECT sender_id, receiver_id, message, created_at
    FROM messages
    WHERE (sender_id = ? AND receiver_id = ?)
       OR (sender_id = ? AND receiver_id = ?)
    ORDER BY created_at ASC
");
$stmt->bind_param("iiii", $my_id, $chat_with, $chat_with, $my_id);
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

echo json_encode($rows);