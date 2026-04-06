<?php
include("../config/db.php");

$report_id = $_GET['report_id'];

$query = "SELECT 
            c.message,
            u.name,
            u.role
          FROM comments c
          JOIN users u ON c.user_id = u.id
          WHERE c.report_id = :report_id
          ORDER BY c.id ASC";

$stmt = $conn->prepare($query);
$stmt->execute([':report_id'=>$report_id]);

$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($data);
?>