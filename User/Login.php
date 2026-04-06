<?php
session_start();
include '../Connection/db.php'; // your database connection

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $user = $result->fetch_assoc();
        if(password_verify($password,$user['password'])){
            // Set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];

            // Redirect to index.php after login
            header("Location: index.php");
            exit(); // important to stop further execution
        } else {
            $message = "Invalid password";
        }
    } else {
        $message = "User not found";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<style>
body{font-family:Arial; background:#f2f2f2; display:flex; justify-content:center; align-items:center; height:100vh;}
.container{background:#fff;padding:30px 40px;border-radius:10px;box-shadow:0 4px 15px rgba(0,0,0,0.2); width:350px;}
input{width:100%; padding:12px; margin:8px 0 15px 0; border:1px solid #ccc; border-radius:5px;}
button{width:100%; padding:12px; background:#3D6B5E; color:#fff; border:none; border-radius:5px; cursor:pointer;}
button:hover{background:#2c4d43;}
.message{text-align:center; margin-bottom:15px; color:red;}
</style>
</head>
<body>
<div class="container">
<h2>Login</h2>
<?php if($message != ""): ?>
<div class="message"><?= $message ?></div>
<?php endif; ?>
<form method="POST" action="">
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit">Login</button>
</form>
<p style="text-align:center;">No account? <a href="register.php">Register</a></p>
</div>
</body>
</html>