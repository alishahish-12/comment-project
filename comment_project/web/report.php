<?php
include("../config/db.php");
session_start();

$user_id = $_SESSION['user_id'];

if(isset($_POST['send'])){
    $message = $_POST['message'];

    $query = "INSERT INTO reports(user_id, message) VALUES($1, $2)";
    pg_query_params($conn, $query, array($user_id, $message));

    header("Location: dashboard.php");
}
?>

<form method="POST">
<textarea name="message" required></textarea><br>
<button name="send">Send</button>
</form>