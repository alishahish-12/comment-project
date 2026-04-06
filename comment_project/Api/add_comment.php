<?php
include("../config/db.php");

$report_id = $_POST['report_id'];
$user_id = $_POST['user_id'];
$message = $_POST['message'];

$query = "INSERT INTO comments (report_id, user_id, message)
VALUES (:report_id, :user_id, :message)";

$stmt = $conn->prepare($query);
$stmt->execute([
    ':report_id' => $report_id,
    ':user_id' => $user_id,
    ':message' => $message
]);

echo json_encode(["status"=>"ok"]);
?>