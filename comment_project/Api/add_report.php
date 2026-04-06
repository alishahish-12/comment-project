<?php
include "config.php";
include "helpers.php";

$result = pg_query($conn, "
    SELECT r.*, u.name 
    FROM reports r
    JOIN users u ON r.user_id = u.id
    ORDER BY r.id DESC
");

$reports = [];

while ($row = pg_fetch_assoc($result)) {
    $reports[] = $row;
}

response("success", $reports);
?>