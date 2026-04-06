<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../Connection/db.php'; // your DB connection file

$user_id = $_SESSION['user_id'];

// Collect POST data
$name = $_POST['name'];
$email = $_POST['email'];
$age = $_POST['age'];
$gender = $_POST['gender'];
$pronouns = $_POST['pronouns'];
$location = $_POST['location'];
$ethnicity = $_POST['ethnicity'];
$height = $_POST['height'];
$job = $_POST['job'];
$company = $_POST['company'];
$education = $_POST['education'];
$school = $_POST['school'];
$bio = $_POST['bio'];
$interests = $_POST['interests'];
$looking_for = $_POST['looking_for'];
$religion = $_POST['religion'];
$politics = $_POST['politics'];
$drinking = $_POST['drinking'];
$smoking = $_POST['smoking'];
$kids = $_POST['kids'];

// Handle profile picture upload
$profile_picture = '';
if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
    $ext = pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION);
    $profile_picture = 'uploads/profile_' . $user_id . '.' . $ext;
    move_uploaded_file($_FILES['profile_picture']['tmp_name'], $profile_picture);
}

// Handle additional photos
$photos = [];
if (!empty($_FILES['photos']['name'][0])) {
    foreach ($_FILES['photos']['tmp_name'] as $index => $tmpName) {
        $ext = pathinfo($_FILES['photos']['name'][$index], PATHINFO_EXTENSION);
        $filePath = 'uploads/photo_' . $user_id . '_' . $index . '.' . $ext;
        move_uploaded_file($tmpName, $filePath);
        $photos[] = $filePath;
    }
}
$photos_str = implode(',', $photos);

// Insert or update profile in DB
$stmt = $conn->prepare("INSERT INTO profiles 
(user_id, name, email, age, gender, pronouns, location, ethnicity, height, job, company, education, school, bio, interests, looking_for, religion, politics, drinking, smoking, kids, profile_picture, photos)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
ON DUPLICATE KEY UPDATE
name=?, email=?, age=?, gender=?, pronouns=?, location=?, ethnicity=?, height=?, job=?, company=?, education=?, school=?, bio=?, interests=?, looking_for=?, religion=?, politics=?, drinking=?, smoking=?, kids=?, profile_picture=?, photos=?");

$params = [$user_id,$name,$email,$age,$gender,$pronouns,$location,$ethnicity,$height,$job,$company,$education,$school,$bio,$interests,$looking_for,$religion,$politics,$drinking,$smoking,$kids,$profile_picture,$photos_str,
$name,$email,$age,$gender,$pronouns,$location,$ethnicity,$height,$job,$company,$education,$school,$bio,$interests,$looking_for,$religion,$politics,$drinking,$smoking,$kids,$profile_picture,$photos_str];

$stmt->bind_param(str_repeat('s', count($params)), ...$params);

if ($stmt->execute()) {
    echo "Profile saved successfully!";
    header("Location: dashboard.php"); // redirect to dashboard
} else {
    echo "Error: " . $stmt->error;
}
?>