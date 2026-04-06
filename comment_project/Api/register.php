<?php
include "config.php";
include "helpers.php";

$data = getJSON();

$name = trim($data['name']);
$email = trim($data['email']);
$password = password_hash($data['password'], PASSWORD_DEFAULT);

// check email exists
$check = pg_query_params($conn, "SELECT id FROM users WHERE email=$1", [$email]);

if (pg_num_rows($check) > 0) {
    response("error", null, "Email already exists");
}

// insert
$result = pg_query_params(
    $conn,
    "INSERT INTO users (name, email, password) VALUES ($1, $2, $3)",
    [$name, $email, $password]
);

if ($result) {
    response("success", null, "Registered successfully");
} else {
    response("error", null, "Register failed");
}
?>