<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

// Adjusting path to find db.php inside the config folder
include __DIR__ . "/../config/db.php";

// Standardizing the response function directly here to avoid include errors
function sendResponse($status, $data = null, $message = null) {
    echo json_encode([
        "status" => $status,
        "data" => $data,
        "message" => $message
    ]);
    exit;
}

$query = "
    SELECT r.id, r.title, r.description, u.name 
    FROM reports r
    LEFT JOIN users u ON r.user_id = u.id
    ORDER BY r.id DESC
";

$result = pg_query($conn, $query);

if (!$result) {
    sendResponse("error", null, "Query failed: " . pg_last_error($conn));
}

$reports = [];
while ($row = pg_fetch_assoc($result)) {
    $reports[] = $row;
}

sendResponse("success", $reports);
?>