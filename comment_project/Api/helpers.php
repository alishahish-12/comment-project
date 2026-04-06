<?php

function response($status, $data = null, $message = null) {
    echo json_encode([
        "status" => $status,
        "data" => $data,
        "message" => $message
    ]);
    exit;
}

function getJSON() {
    return json_decode(file_get_contents("php://input"), true);
}

?>