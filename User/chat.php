<?php
session_start();

// For testing, assign random user IDs
$my_id = $_GET['my_id'] ?? 1;
$chat_with_id = $_GET['chat_with'] ?? 2;

?>
<!DOCTYPE html>
<html>
<head>
  <title>Chat Test</title>
  <style>
    #chatBox { height: 300px; overflow-y: auto; border: 1px solid #ccc; padding: 10px; }
    .msg { margin-bottom: 10px; }
    .sent { text-align: right; color: blue; }
    .received { text-align: left; color: green; }
  </style>
</head>
<body>

<div id="chatBox"></div>
<input type="text" id="chatInput" placeholder="Type message">
<button id="sendBtn">Send</button>

<script src="https://cdn.socket.io/4.5.4/socket.io.min.js"></script>
<script>
const myId = <?= (int)$my_id ?>;
const chatWithId = <?= (int)$chat_with_id ?>;

const chatBox = document.getElementById("chatBox");
const chatInput = document.getElementById("chatInput");
const sendBtn = document.getElementById("sendBtn");

const socket = io("http://localhost:3000");

// Inform server
socket.emit("user_connected", { userId: myId });

// Receive messages
socket.on("receive_message", data => {
  const div = document.createElement("div");
  div.className = data.senderId == myId ? 'msg sent' : 'msg received';
  div.textContent = data.senderId + ": " + data.message;
  chatBox.appendChild(div);
  chatBox.scrollTop = chatBox.scrollHeight;
});

// Send message
function sendMessage() {
  const msg = chatInput.value.trim();
  if (!msg) return;

  socket.emit("send_message", {
    senderId: myId,
    receiverId: chatWithId,
    message: msg
  });

  chatInput.value = '';
}

sendBtn.addEventListener("click", sendMessage);
chatInput.addEventListener("keydown", e => {
  if (e.key === "Enter") sendMessage();
});
</script>

</body>
</html>