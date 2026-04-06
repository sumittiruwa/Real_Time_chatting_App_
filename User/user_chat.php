<?php
include 'header.php';
include '../Connection/db.php';

$user_id = $_SESSION['user_id'] ?? null;
$user_name = $_SESSION['name'] ?? null;

if(!$user_id){ 
    header("Location: login.php"); 
    exit; 
}

// Get the user you are chatting with
$chat_user_id = $_GET['user_id'] ?? null;
if(!$chat_user_id){
    die("No user selected");
}

$stmt = $conn->prepare("SELECT user_id, name, profile_picture FROM profiles WHERE user_id = ?");
$stmt->bind_param("i", $chat_user_id);
$stmt->execute();
$result = $stmt->get_result();
$chat_user = $result->fetch_assoc();
if(!$chat_user){
    die("User not found");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Chat with <?= htmlspecialchars($chat_user['name']) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.socket.io/4.5.4/socket.io.min.js"></script>
<style>
#chatBox { border:1px solid #ccc; height:400px; overflow-y:auto; padding:10px; margin-bottom:10px; }
#chatInput { width:100%; margin-bottom:5px; }
</style>
</head>
<body>
<div class="container mt-4">
<h3>Chat with <?= htmlspecialchars($chat_user['name']) ?></h3>
<div id="chatBox"></div>
<input type="text" id="chatInput" class="form-control" placeholder="Type a message...">
<button id="sendBtn" class="btn btn-primary mt-2 w-100">Send</button>
<a href="matches.php" class="btn btn-secondary mt-2 w-100">Back to Matches</a>
</div>

<script>
const myId = <?= $user_id ?>;
const myName = "<?= addslashes($user_name) ?>";
const chatUserId = <?= $chat_user['user_id'] ?>;
const chatUserName = "<?= addslashes($chat_user['name']) ?>";

const socket = io("http://localhost:3000");
socket.emit("user_connected",{userId:myId});

// Receive messages
socket.on("receive_message", data => {
    if(data.receiverId == myId && data.senderId == chatUserId){
        const box = document.getElementById("chatBox");
        box.innerHTML += `<div><b>${data.senderName}:</b> ${data.message}</div>`;
        box.scrollTop = box.scrollHeight;
    }
});

// Send message
document.getElementById("sendBtn").addEventListener("click", ()=>{
    const msg = document.getElementById("chatInput").value.trim();
    if(!msg) return;

    socket.emit("send_message",{
        senderId: myId,
        receiverId: chatUserId,
        message: msg,
        senderName: myName
    });

    const box = document.getElementById("chatBox");
    box.innerHTML += `<div><b>You:</b> ${msg}</div>`;
    box.scrollTop = box.scrollHeight;
    document.getElementById("chatInput").value='';
});
</script>
</body>
</html>