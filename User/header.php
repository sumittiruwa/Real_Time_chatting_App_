<?php
session_start();
$user_id = $_SESSION['user_id'] ?? null;
$user_name = $_SESSION['name'] ?? null;
?>
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
<div class="container-fluid">
  <a class="navbar-brand" href="#">💖 DatingApp</a>
  <ul class="navbar-nav me-auto mb-2 mb-lg-0">
    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
    <li class="nav-item"><a class="nav-link" href="matches.php">Matches</a></li>
    <li class="nav-item position-relative">
        <a class="nav-link" href="notification_chat.php" id="chatHeader" onclick="openChatBox()">
            Chat
            <span id="newMsgBadge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="display:none;">0</span>
        </a>
    </li>
  </ul>
  <?php if($user_name): ?>
    <span class="navbar-text me-3">Hello, <?= htmlspecialchars($user_name) ?></span>
    <a class="btn btn-outline-danger" href="logout.php">Logout</a>
  <?php else: ?>
    <a class="btn btn-outline-primary" href="login.php">Login</a>
  <?php endif; ?>
</div>
</nav>

<!-- Optional Chat Box (can also be in matches.php) -->
<div id="chatContainer" style="display:none; position:fixed; bottom:10px; right:10px; width:300px; max-height:400px; background:#f9f9f9; border:1px solid #ccc; border-radius:5px; padding:10px; z-index:999;">
    <h5 id="chatWithTitle"></h5>
    <div id="chatBox" style="height:300px; overflow-y:auto; background:#fff; border:1px solid #ccc; border-radius:5px; padding:5px;"></div>
    <input type="text" id="chatInput" placeholder="Type message..." class="form-control mt-2">
    <button id="sendBtn" class="btn btn-primary mt-2 w-100">Send</button>
    <button onclick="closeChatBox()" class="btn btn-secondary mt-1 w-100">Close</button>
</div>

<script src="https://cdn.socket.io/4.5.4/socket.io.min.js"></script>
<script>
<?php if($user_id): ?>

const myId = <?= $user_id ?>;
let currentChatId = null;

// Connect to Socket.IO server
const socket = io("http://localhost:3000");

// Tell server user connected
socket.emit("user_connected",{userId: myId});

// Show chat box for a selected user
function openChatBox(userId = null, userName = null){
    currentChatId = userId;
    document.getElementById('chatContainer').style.display='block';
    document.getElementById('chatWithTitle').innerText = userName ? 'Chat with ' + userName : 'All Chats';
    document.getElementById('newMsgBadge').style.display='none';
    document.getElementById('newMsgBadge').innerText = '0';
    document.getElementById('chatBox').innerHTML = '';
}

// Close chat box
function closeChatBox(){
    document.getElementById('chatContainer').style.display='none';
    currentChatId = null;
}

// Receive new message
socket.on("receive_message", data=>{
    if(data.receiverId == myId){
        // Show notification badge if chat not open with sender
        if(currentChatId !== data.senderId){
            const badge = document.getElementById("newMsgBadge");
            badge.style.display = "inline-block";
            badge.innerText = parseInt(badge.innerText || "0") + 1;
        } else {
            // Append message if chat is open
            const box = document.getElementById("chatBox");
            box.innerHTML += `<div><b>${data.senderName}:</b> ${data.message}</div>`;
            box.scrollTop = box.scrollHeight;
        }
    }
});

// Send message
document.getElementById("sendBtn").addEventListener("click", ()=>{
    const msg = document.getElementById("chatInput").value.trim();
    if(!msg || !currentChatId) return;
    socket.emit("send_message",{
        senderId: myId,
        receiverId: currentChatId,
        message: msg,
        senderName: "<?= addslashes($user_name) ?>"
    });
    const box = document.getElementById("chatBox");
    box.innerHTML += `<div><b>You:</b> ${msg}</div>`;
    box.scrollTop = box.scrollHeight;
    document.getElementById("chatInput").value = '';
});

<?php endif; ?>
</script>