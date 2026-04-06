<?php
include("../config/db.php");
session_start();

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    // ✅ SAX: username, ma aha name
    $query = "SELECT * FROM users WHERE username=$1 AND password=$2 LIMIT 1";
    $result = pg_query_params($conn, $query, array($username, $password));

    // ❗ hubi haddii query shaqeysay
    if($result && pg_num_rows($result) > 0){
        $user = pg_fetch_assoc($result);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        header("Location: dashboard.php");
        exit();
    } else {
        echo "❌ Login failed (username ama password qalad ah)";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<style>
body{
    font-family:Arial;
    background:#2c3e50;
    color:white;
    text-align:center;
    margin-top:100px;
}
input{
    padding:10px;
    margin:10px;
    width:200px;
}
button{
    padding:10px 20px;
    background:#1abc9c;
    border:none;
    color:white;
}
</style>
</head>
<body>

<h2>🔐 Login</h2>

<form method="POST">
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button name="login">Login</button>
</form>

</body>
</html>