<?php
session_start();
include '../Connection/db.php';

$my_id   = $_SESSION['user_id'] ?? null;
$my_name = $_SESSION['name'] ?? null;

if (!$my_id) { header("Location: login.php"); exit; }

$chat_with_id   = isset($_GET['user_id']) ? (int)$_GET['user_id'] : null;
$chat_with_name = isset($_GET['name']) ? htmlspecialchars($_GET['name']) : 'User';

if (!$chat_with_id) { header("Location: matches.php"); exit; }

// Fetch profile picture only
$stmt = $conn->prepare("SELECT profile_picture FROM profiles WHERE user_id=?");
$stmt->bind_param("i", $chat_with_id);
$stmt->execute();
$profile = $stmt->get_result()->fetch_assoc();
$chat_with_pic = $profile['profile_picture'] ?? 'assets/default-avatar.png';

// Fetch old messages
$stmt = $conn->prepare("SELECT * FROM messages 
    WHERE (sender_id=? AND receiver_id=?) OR (sender_id=? AND receiver_id=?) 
    ORDER BY created_at ASC");
$stmt->bind_param("iiii", $my_id, $chat_with_id, $chat_with_id, $my_id);
$stmt->execute();
$messages = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Chat with <?= $chat_with_name ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{font-family:Arial,sans-serif; background:#f2f2f2; margin:0; padding:0;}
.chat-header{display:flex; align-items:center; background:#fff; padding:10px 15px; border-bottom:1px solid #ddd; border-radius:10px 10px 0 0;}
.chat-header img{width:50px; height:50px; border-radius:50%; margin-right:10px; object-fit:cover;}
.chat-header .info h5{margin:0; font-size:1.1rem;}
#chatBox{height:300px; overflow-y:auto; padding:10px; background:#fff; border-left:1px solid #ddd; border-right:1px solid #ddd;}
.msg{margin-bottom:10px; max-width:70%; padding:8px 10px; border-radius:8px; position:relative;}
.msg.sent{background:#007bff; color:white; margin-left:auto;}
.msg.received{background:#e9ecef; color:#333; margin-right:auto;}
.msg .meta{font-size:0.65rem; color:gray; margin-top:2px; text-align:right;}
.chat-input{display:flex; border-top:1px solid #ddd; background:#fff; padding:10px; border-radius:0 0 10px 10px;}
.chat-input input{flex:1; padding:8px 10px; border-radius:20px; border:1px solid #ccc; margin-right:10px;}
.chat-input button{border:none; background:#007bff; color:white; padding:0 15px; border-radius:50%; cursor:pointer;}
</style>
</head>
<body>

<div class="container mt-3 p-0" style="max-width:500px;">
    <div class="chat-header">
        <img src="<?= htmlspecialchars($chat_with_pic) ?>" alt="<?= $chat_with_name ?>">
        <div class="info">
            <h5><?= $chat_with_name ?></h5>
        </div>
    </div>

    <div id="chatBox">
        <?php foreach($messages as $msg): ?>
            <div class="msg <?= $msg['sender_id']==$my_id?'sent':'received' ?>">
                <?= $msg['sender_id'] != $my_id ? "<strong>{$chat_with_name}</strong><br>" : "" ?>
                <?= htmlspecialchars($msg['message']) ?>
                <div class="meta"><?= date('H:i', strtotime($msg['created_at'])) ?></div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="chat-input">
        <input type="text" id="chatInput" placeholder="Type a message...">
        <button id="sendBtn">&#10148;</button>
    </div>
</div>

<script src="https://cdn.socket.io/4.5.4/socket.io.min.js"></script>
<script>
const myId = <?= $my_id ?>;
const myName = "<?= addslashes($my_name) ?>";
const chatWithId = <?= $chat_with_id ?>;

const chatBox = document.getElementById("chatBox");
const chatInput = document.getElementById("chatInput");
const sendBtn = document.getElementById("sendBtn");

const socket = io("http://localhost:3000");
socket.emit("user_connected",{userId: myId});

// Receive messages
socket.on("receive_message", data => {
    if(data.receiverId == myId && data.senderId == chatWithId){
        const div = document.createElement("div");
        div.className = "msg received";
        div.innerHTML = `<strong>${data.senderName}</strong><br>${data.message} <div class="meta">${new Date().toLocaleTimeString()}</div>`;
        chatBox.appendChild(div);
        chatBox.scrollTop = chatBox.scrollHeight;
    }
});

// Send messages
function sendMessage(){
    const msg = chatInput.value.trim();
    if(!msg) return;

    const div = document.createElement("div");
    div.className = "msg sent";
    div.innerHTML = `<strong>You</strong><br>${msg} <div class="meta">${new Date().toLocaleTimeString()}</div>`;
    chatBox.appendChild(div);
    chatBox.scrollTop = chatBox.scrollHeight;

    socket.emit("send_message",{
        senderId: myId,
        receiverId: chatWithId,
        message: msg,
        senderName: myName
    });

    chatInput.value = '';
}

sendBtn.addEventListener("click", sendMessage);
chatInput.addEventListener("keydown", e => {
    if(e.key === "Enter" && !e.shiftKey){
        e.preventDefault();
        sendMessage();
    }
});
</script>
</body>
</html>