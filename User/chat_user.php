<?php
session_start();
include '../Connection/db.php';

$my_id   = $_SESSION['user_id'] ?? null;
$my_name = $_SESSION['name'] ?? null;

if (!$my_id) { header("Location: login.php"); exit; }

$chat_with_id   = isset($_GET['user_id']) ? (int)$_GET['user_id'] : null;
$chat_with_name = isset($_GET['name']) ? htmlspecialchars($_GET['name']) : 'User';

if (!$chat_with_id) { header("Location: matches.php"); exit; }

// Fetch profile picture
$stmt = $conn->prepare("SELECT profile_picture FROM profiles WHERE id=?");
$stmt->bind_param("i", $chat_with_id);
$stmt->execute();
$profile = $stmt->get_result()->fetch_assoc();
$chat_with_pic = $profile['profile_picture'] ?? 'uploads/default-avatar.png';

// Fetch messages
$stmt = $conn->prepare("SELECT * FROM messages 
    WHERE (sender_id=? AND receiver_id=?) OR (sender_id=? AND receiver_id=?) 
    ORDER BY created_at ASC");
$stmt->bind_param("iiii", $my_id, $chat_with_id, $chat_with_id, $my_id);
$stmt->execute();
$messages = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
<title>Chat</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
<style>
  :root {
      --coral:        #D85A30;
      --coral-light:  #FAECE7;
      --coral-mid:    #F0997B;
      --coral-dark:   #993C1D;
      --bg:           #FAFAF8;
      --bg-card:      #FFFFFF;
      --bg-subtle:    #F4F3EF;
      --text-primary: #1A1916;
      --text-muted:   #7A7870;
      --text-hint:    #B0AEA8;
      --border:       rgba(26,25,22,.10);
      --border-md:    rgba(26,25,22,.18);
      --radius-sm:    8px;
      --radius-md:    14px;
      --radius-lg:    20px;
      --shadow-card:  0 2px 20px rgba(26,25,22,.06);
      --shadow-hover: 0 8px 32px rgba(26,25,22,.12);
      --font-display: 'Playfair Display', Georgia, serif;
      --font-body:    'DM Sans', sans-serif;
      --transition:   .22s cubic-bezier(.4,0,.2,1);
  }

  * { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    background: var(--bg);
    font-family: var(--font-body);
    color: var(--text-primary);
    display: flex;
    justify-content: center;
    align-items: flex-start;
    min-height: 100vh;
    padding: 24px 12px;
  }

  .chat-wrapper {
    width: 100%;
    max-width: 520px;
    background: var(--bg-card);
    border: 1px solid var(--border-md);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-card);
    display: flex;
    flex-direction: column;
    overflow: hidden;
  }

  /* ── Header ── */
  .chat-header {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 18px;
    background: var(--bg-card);
    border-bottom: 1px solid var(--border);
  }

  .chat-header img {
    width: 46px;
    height: 46px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid var(--coral-light);
  }

  .chat-header .header-info h5 {
    font-family: var(--font-display);
    font-size: 17px;
    font-weight: 600;
    color: var(--text-primary);
    margin: 0;
    line-height: 1.2;
  }

  #statusText {
    font-size: 12px;
    color: var(--text-muted);
    font-family: var(--font-body);
  }

  /* ── Chat Box ── */
  #chatBox {
    flex: 1;
    height: 440px;
    overflow-y: auto;
    background: var(--bg);
    padding: 18px 16px;
    display: flex;
    flex-direction: column;
    gap: 4px;
    scroll-behavior: smooth;
  }

  #chatBox::-webkit-scrollbar { width: 4px; }
  #chatBox::-webkit-scrollbar-track { background: transparent; }
  #chatBox::-webkit-scrollbar-thumb { background: var(--border-md); border-radius: 99px; }

  /* ── Message bubbles ── */
  .msg-group {
    display: flex;
    flex-direction: column;
    max-width: 72%;
    gap: 2px;
  }

  .msg-group.sent  { align-self: flex-end; align-items: flex-end; }
  .msg-group.received { align-self: flex-start; align-items: flex-start; }

  .msg {
    padding: 9px 14px;
    border-radius: var(--radius-md);
    font-size: 14px;
    line-height: 1.55;
    word-break: break-word;
    transition: var(--transition);
  }

  .msg-group.sent .msg {
    background: var(--coral);
    color: #fff;
    border-bottom-right-radius: var(--radius-sm);
  }

  .msg-group.received .msg {
    background: var(--bg-card);
    color: var(--text-primary);
    border: 1px solid var(--border);
    border-bottom-left-radius: var(--radius-sm);
  }

  .msg-time {
    font-size: 10px;
    color: var(--text-hint);
    padding: 0 4px;
    font-family: var(--font-body);
    letter-spacing: 0.02em;
  }

  /* ── Input area ── */
  .chat-input {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 16px;
    background: var(--bg-card);
    border-top: 1px solid var(--border);
  }

  .chat-input input {
    flex: 1;
    padding: 10px 16px;
    border: 1px solid var(--border-md);
    border-radius: var(--radius-md);
    font-family: var(--font-body);
    font-size: 14px;
    color: var(--text-primary);
    background: var(--bg-subtle);
    outline: none;
    transition: var(--transition);
  }

  .chat-input input::placeholder { color: var(--text-hint); }

  .chat-input input:focus {
    border-color: var(--coral-mid);
    background: var(--bg-card);
    box-shadow: 0 0 0 3px rgba(216,90,48,.12);
  }

  .chat-input button {
    padding: 10px 20px;
    background: var(--coral);
    color: #fff;
    border: none;
    border-radius: var(--radius-md);
    font-family: var(--font-body);
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: var(--transition);
    white-space: nowrap;
  }

  .chat-input button:hover  { background: var(--coral-dark); }
  .chat-input button:active { transform: scale(.97); }
</style>
</head>
<body>

<div class="chat-wrapper">

  <!-- HEADER -->
  <div class="chat-header">
    <img src="<?= htmlspecialchars($chat_with_pic) ?>" alt="Avatar">
    <div class="header-info">
      <h5><?= $chat_with_name ?></h5>
      <span id="statusText">Checking...</span>
    </div>
  </div>

  <!-- CHAT BOX -->
  <div id="chatBox">
    <?php foreach($messages as $msg):
      $side = $msg['sender_id'] == $my_id ? 'sent' : 'received';
      $ts   = date('h:i A', strtotime($msg['created_at']));
    ?>
    <div class="msg-group <?= $side ?>">
      <div class="msg"><?= htmlspecialchars($msg['message']) ?></div>
      <span class="msg-time"><?= $ts ?></span>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- INPUT -->
  <div class="chat-input">
    <input type="text" id="chatInput" placeholder="Type a message…">
    <button onclick="sendMessage()">Send</button>
  </div>

</div>

<script src="https://cdn.socket.io/4.5.4/socket.io.min.js"></script>
<script>
const myId       = <?= $my_id ?>;
const myName     = "<?= addslashes($my_name) ?>";
const chatWithId = <?= $chat_with_id ?>;

const socket    = io("http://localhost:3000");
const chatBox   = document.getElementById("chatBox");
const chatInput = document.getElementById("chatInput");
const statusText = document.getElementById("statusText");

// ── Helpers ──────────────────────────────────────
function formatTime(date){
    let h = date.getHours(), m = date.getMinutes();
    const ampm = h >= 12 ? 'PM' : 'AM';
    h = h % 12 || 12;
    return `${h}:${String(m).padStart(2,'0')} ${ampm}`;
}

function appendMessage(text, side){
    const group = document.createElement("div");
    group.className = `msg-group ${side}`;

    const bubble = document.createElement("div");
    bubble.className = "msg";
    bubble.textContent = text;

    const time = document.createElement("span");
    time.className = "msg-time";
    time.textContent = formatTime(new Date());

    group.appendChild(bubble);
    group.appendChild(time);
    chatBox.appendChild(group);
    chatBox.scrollTop = chatBox.scrollHeight;
}

// CONNECT USER
socket.emit("user_connected", { userId: myId });

// ── RECEIVE MESSAGE ───────────────────────────────
socket.on("receive_message", data => {
    if ((data.senderId == chatWithId && data.receiverId == myId) ||
        (data.senderId == myId      && data.receiverId == chatWithId)) {

        if (data.senderId != myId) {
            appendMessage(data.message, "received");
        }
    }
});

// ── SEND MESSAGE ──────────────────────────────────
function sendMessage(){
    const msg = chatInput.value.trim();
    if (!msg) return;

    appendMessage(msg, "sent");

    socket.emit("send_message", {
        senderId:   myId,
        receiverId: chatWithId,
        message:    msg,
        senderName: myName
    });

    fetch('save_message.php', {
        method:  'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body:    'receiver_id=' + chatWithId + '&message=' + encodeURIComponent(msg)
    });

    chatInput.value = '';
}

// ENTER KEY
chatInput.addEventListener("keydown", e => {
    if (e.key === "Enter") sendMessage();
});

// ── ONLINE / OFFLINE STATUS ───────────────────────
socket.on("update_user_status", data => {
    if (data.userId == chatWithId) {
        if (data.status === "online") {
            statusText.innerHTML = "🟢 Online";
            statusText.style.color = "green";
        } else {
            statusText.innerHTML = "🔴 Offline";
            statusText.style.color = "gray";
        }
    }
});

socket.emit("check_user_status", chatWithId);

// Scroll to bottom on load
chatBox.scrollTop = chatBox.scrollHeight;
</script>

</body>
</html>