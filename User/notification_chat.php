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
    <li class="nav-item dropdown position-relative">
        <a class="nav-link dropdown-toggle" href="#" id="chatDropdownLink" role="button" data-bs-toggle="dropdown">
            Chat
            <span id="newMsgBadge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="display:none;">0</span>
        </a>
        <ul class="dropdown-menu" id="chatDropdown" aria-labelledby="chatDropdownLink" style="width:300px;">
            <li class="dropdown-item text-center text-muted">Loading...</li>
        </ul>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.socket.io/4.5.4/socket.io.min.js"></script>
<script>
<?php if($user_id): ?>

const myId = <?= $user_id ?>;
const socket = io("http://localhost:3000");

// Tell server user connected
socket.emit("user_connected",{userId: myId});

// Update chat notifications
function fetchNotifications(){
    fetch('notification_chat.php')
        .then(res => res.json())
        .then(data => {
            const dropdown = document.getElementById("chatDropdown");
            dropdown.innerHTML = '';

            if(data.length === 0){
                dropdown.innerHTML = '<li class="dropdown-item text-center text-muted">No new messages</li>';
                document.getElementById("newMsgBadge").style.display='none';
                return;
            }

            let count = 0;
            data.forEach(msg => {
                count++;
                const li = document.createElement("li");
                li.className = "dropdown-item d-flex align-items-center";
                li.style.cursor = "pointer";
                li.innerHTML = `
                    <img src="${msg.profilePicture}" style="width:35px;height:35px;border-radius:50%;margin-right:10px;">
                    <div>
                        <strong>${msg.senderName}</strong><br>
                        <span class="text-muted small">${msg.message}</span>
                    </div>
                    <span class="text-muted small ms-auto">${msg.time}</span>
                `;
                li.addEventListener("click", ()=>{
                    window.location.href = `chat_user.php?user_id=${msg.senderId}&name=${encodeURIComponent(msg.senderName)}`;
                });
                dropdown.appendChild(li);
            });

            const badge = document.getElementById("newMsgBadge");
            badge.style.display = count ? "inline-block" : "none";
            badge.innerText = count;
        });
}

// Fetch on load
fetchNotifications();

// Listen real-time messages
socket.on("receive_message", data=>{
    if(data.receiverId == myId){
        fetchNotifications(); // update dropdown & badge
    }
});

<?php endif; ?>
</script>