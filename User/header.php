<?php
session_start();
$user_name = $_SESSION['name'] ?? null;
$user_id = $_SESSION['user_id'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dating App</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        body {font-family: Arial, sans-serif; background: #f2f2f2;}
        .navbar-brand {font-weight:bold;}
        .container-home {max-width: 1000px; margin: 30px auto;}
        .card-profile {margin-bottom: 20px;}
        .modal-body input, .modal-body select {margin-bottom: 10px;}
        .btn-outline-primary, .btn-outline-success {margin-right: 5px;}
    </style>
    <!-- Socket.IO -->
    <script src="https://cdn.socket.io/4.5.4/socket.io.min.js"></script>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">💖 DatingApp</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Matches</a></li>
        <li class="nav-item position-relative"><a class="nav-link" href="#">
            Chat
            <span id="new-msg" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="display:none;">0</span>
        </a></li>
      </ul>

      <?php if($user_name): ?>
        <span class="navbar-text me-3">Hello, <?= htmlspecialchars($user_name) ?></span>
        <a class="btn btn-outline-primary me-2" href="setup_profile.php">Set Up Profile</a>
        <a class="btn btn-outline-danger" href="logout.php">Logout</a>
      <?php else: ?>
        <button class="btn btn-outline-primary me-2" data-bs-toggle="modal" data-bs-target="#loginModal">Login</button>
        <button class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#registerModal">Register</button>
      <?php endif; ?>
    </div>
  </div>
</nav>

<!-- HOME CONTENT -->
<div class="container container-home">
    <h2 class="mb-4 text-center">Welcome to DatingApp</h2>
    <div class="row">
        <!-- Example profile cards -->
        <div class="col-md-4">
            <div class="card card-profile">
                <img src="https://via.placeholder.com/300x300" class="card-img-top" alt="Profile">
                <div class="card-body">
                    <h5 class="card-title">Jane Doe, 28</h5>
                    <p class="card-text">Software Engineer from NYC. Loves music, travel, and coffee.</p>
                    <a href="#" class="btn btn-primary w-100">Like</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-profile">
                <img src="https://via.placeholder.com/300x300" class="card-img-top" alt="Profile">
                <div class="card-body">
                    <h5 class="card-title">John Smith, 30</h5>
                    <p class="card-text">Marketing Manager from LA. Enjoys hiking and cooking.</p>
                    <a href="#" class="btn btn-primary w-100">Like</a>
                </div>
            </div>
        </div>
        <!-- Add more profiles as needed -->
    </div>
</div>

<!-- LOGIN MODAL -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="loginForm">
        <div class="modal-header">
          <h5 class="modal-title">Login</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <div id="login-msg" class="text-danger mb-2"></div>
            <input type="email" name="email" placeholder="Email" class="form-control" required>
            <input type="password" name="password" placeholder="Password" class="form-control" required>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary w-100">Login</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- REGISTER MODAL -->
<div class="modal fade" id="registerModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="registerForm">
        <div class="modal-header">
          <h5 class="modal-title">Register</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <div id="register-msg" class="text-danger mb-2"></div>
            <input type="text" name="name" placeholder="Full Name" class="form-control" required>
            <input type="email" name="email" placeholder="Email" class="form-control" required>
            <input type="password" name="password" placeholder="Password" class="form-control" required>
            <select name="gender" class="form-control" required>
                <option value="">Select Gender</option>
                <option>Male</option>
                <option>Female</option>
                <option>Other</option>
            </select>
            <input type="number" name="age" placeholder="Age" class="form-control" required>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success w-100">Register</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
// AJAX Login
document.getElementById("loginForm").addEventListener("submit", function(e){
    e.preventDefault();
    const form = new FormData(this);
    fetch("login.php", { method:"POST", body: form })
        .then(res=>res.text())
        .then(data=>{
            if(data.includes("successful")){
                location.reload();
            } else {
                document.getElementById("login-msg").innerText = data;
            }
        });
});

// AJAX Register
document.getElementById("registerForm").addEventListener("submit", function(e){
    e.preventDefault();
    const form = new FormData(this);
    fetch("register.php", { method:"POST", body: form })
        .then(res=>res.text())
        .then(data=>{
            document.getElementById("register-msg").innerText = data;
            if(data.includes("successful")) this.reset();
        });
});
</script>

<?php if($user_id): ?>
<script>
// Socket.IO chat
const socket = io("http://localhost:3000");
socket.emit("user_connected", {userId: <?= $user_id ?>});
socket.on("receive_message", data => {
    if(data.receiverId == <?= $user_id ?>){
        const badge = document.getElementById("new-msg");
        badge.style.display = "inline-block";
        badge.innerText = parseInt(badge.innerText || "0") + 1;
    }
});
</script>
<?php endif; ?>

</body>
</html>