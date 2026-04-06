<?php
include 'header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../Connection/db.php';


$user_id = $_SESSION['user_id'];

// Fetch user profile
$stmt = $conn->prepare("SELECT * FROM profiles WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Dashboard</title>
<style>
body {
  font-family: Arial;
  background: #f5f5f5;
  padding: 20px;
}

.card {
  background: white;
  padding: 20px;
  border-radius: 10px;
  max-width: 800px;
  margin: auto;
}

.profile-img {
  width: 120px;
  height: 120px;
  border-radius: 50%;
  object-fit: cover;
}

.gallery img {
  width: 120px;
  height: 120px;
  object-fit: cover;
  margin: 5px;
  border-radius: 10px;
}
</style>
</head>
<body>

<div class="card">

<h2>Welcome, <?php echo $user['name']; ?> 👋</h2>

<!-- Profile Picture -->
<img src="<?php echo $user['profile_picture']; ?>" class="profile-img">

<hr>

<p><b>Email:</b> <?php echo $user['email']; ?></p>
<p><b>Age:</b> <?php echo $user['age']; ?></p>
<p><b>Gender:</b> <?php echo $user['gender']; ?></p>
<p><b>Location:</b> <?php echo $user['location']; ?></p>
<p><b>Bio:</b> <?php echo $user['bio']; ?></p>
<p><b>Interests:</b> <?php echo $user['interests']; ?></p>
<p><b>Looking For:</b> <?php echo $user['looking_for']; ?></p>

<hr>

<h3>Photos</h3>

<div class="gallery">
<?php
if (!empty($user['photos'])) {
    $photos = explode(',', $user['photos']);

    foreach ($photos as $photo) {
        echo "<img src='$photo'>";
    }
} else {
    echo "<p>No photos uploaded</p>";
}
?>
</div>

</div>

</body>
</html>