<?php
include '../config/db.php';

if(isset($_POST['send'])){
    $id = $_POST['report_id'];
    $reply = $_POST['reply'];

    pg_query($conn, "UPDATE reports SET reply='$reply' WHERE id='$id'");
}

header("Location: admin.php");