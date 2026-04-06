<?php
session_start();
include("../config/db.php");

$email = $_POST['email'];
$password = $_POST['password'];

$query = "SELECT * FROM users WHERE email=:email AND password=:password";
$stmt = $conn->prepare($query);
$stmt->execute([
    ':email' => $email,
    ':password' => $password
]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    $_SESSION['user'] = $user;
    header("Location: ../web/dashboard.php");
} else {
    echo "Wrong email or password";
}
?>