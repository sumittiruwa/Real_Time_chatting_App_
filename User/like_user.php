<?php
session_start();
if (!isset($_SESSION['user_id'])) exit('Not logged in');
include '../Connection/db.php';

$user_id = $_SESSION['user_id'];
$liked_id = $_POST['liked_user_id'];

// Insert like
$stmt = $conn->prepare("INSERT INTO likes (user_id, liked_user_id) VALUES (?, ?)");
$stmt->bind_param("ii", $user_id, $liked_id);
$stmt->execute();
$stmt->close();

// Check if the other user liked back
$stmt = $conn->prepare("SELECT * FROM likes WHERE user_id=? AND liked_user_id=?");
$stmt->bind_param("ii", $liked_id, $user_id);
$stmt->execute();
$stmt->store_result();
if($stmt->num_rows > 0){
    // It's a match
    $stmt2 = $conn->prepare("INSERT INTO matches (user1_id, user2_id) VALUES (?, ?)");
    $stmt2->bind_param("ii", $user_id, $liked_id);
    $stmt2->execute();
    $stmt2->close();
    echo "It's a Match! 💖";
}else{
    echo "Liked!";
}
$stmt->close();
?>