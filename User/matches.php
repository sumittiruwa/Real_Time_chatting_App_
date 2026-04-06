<?php
session_start();
include 'header.php';
include '../Connection/db.php';

$user_id   = $_SESSION['user_id'] ?? null;
$user_name = $_SESSION['name']    ?? null;

if (!$user_id) {
    header("Location: login.php");
    exit;
}

$stmt = $conn->prepare("SELECT user_id, name, profile_picture FROM profiles WHERE user_id != ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$users = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Matches</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: 'Poppins', sans-serif;
    background: #f0f2f5;
    min-height: 100vh;
  }

  .page-header {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: #fff;
    text-align: center;
    padding: 30px 20px 20px;
  }

  .page-header h2 { font-size: 1.8rem; font-weight: 600; }
  .page-header p  { opacity: 0.85; font-size: 0.9rem; margin-top: 4px; }

  .matches {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 24px;
    padding: 30px 24px;
    max-width: 1200px;
    margin: 0 auto;
  }

  .match-card {
    background: #fff;
    border-radius: 16px;
    padding: 24px 16px 20px;
    text-align: center;
    box-shadow: 0 4px 16px rgba(0,0,0,0.08);
    transition: transform 0.2s, box-shadow 0.2s;
    position: relative;
    overflow: hidden;
  }

  .match-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 4px;
    background: linear-gradient(90deg, #667eea, #764ba2);
  }

  .match-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.12);
  }

  .match-card img {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #667eea;
    margin-bottom: 12px;
  }

  .match-card h4 {
    font-size: 1rem;
    font-weight: 600;
    color: #333;
    margin-bottom: 14px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .chat-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: #fff;
    padding: 9px 20px;
    border-radius: 25px;
    text-decoration: none;
    font-size: 0.88rem;
    font-weight: 500;
    transition: opacity 0.2s, transform 0.15s;
  }

  .chat-btn:hover {
    opacity: 0.9;
    color: #fff;
    transform: scale(1.04);
  }

  .unread-badge {
    background: #ff4757;
    color: #fff;
    font-size: 0.7rem;
    font-weight: 700;
    padding: 1px 6px;
    border-radius: 10px;
    display: none;
  }

  .no-users {
    text-align: center;
    color: #888;
    padding: 60px 20px;
    font-size: 1rem;
    grid-column: 1 / -1;
  }
</style>
</head>
<body>

<div class="page-header">
  <h2>👥 All Users</h2>
  <p>Click Chat to start a conversation</p>
</div>

<div class="matches">
<?php if (empty($users)): ?>
  <div class="no-users">😕 No other users found.</div>
<?php else: ?>
  <?php foreach ($users as $u): ?>
  <div class="match-card" data-userid="<?= (int)$u['user_id'] ?>">
    <img
      src="<?= htmlspecialchars($u['profile_picture']) ?>"
      alt="<?= htmlspecialchars($u['name']) ?>"
      onerror="this.src='assets/default-avatar.png'"
    >
    <h4><?= htmlspecialchars($u['name']) ?></h4>
    <a 
  href="chat_user.php?user_id=<?= (int)$u['user_id'] ?>&name=<?= urlencode($u['name']) ?>"
  class="chat-btn"
>
  💬 Chat
  <span class="unread-badge" id="badge-<?= (int)$u['user_id'] ?>">0</span>
</a>
  </div>
  <?php endforeach; ?>
<?php endif; ?>
</div>

<!-- Socket.io: only for live unread badge updates while on this page -->
<script src="https://cdn.socket.io/4.5.4/socket.io.min.js"></script>
<script>
const myId = <?= (int)$user_id ?>;

const socket = io("http://localhost:3000");
socket.emit("user_connected", { userId: myId });

// Show unread badge when a message arrives while browsing matches
socket.on("receive_message", data => {
  if (data.receiverId != myId) return;

  const badge = document.getElementById(`badge-${data.senderId}`);
  if (!badge) return;

  const current = parseInt(badge.innerText) || 0;
  badge.innerText = current + 1;
  badge.style.display = "inline-block";
});
</script>
</body>
</html>