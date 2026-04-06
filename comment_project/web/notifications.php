<?php
include("../config/db.php");
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$query = "SELECT * FROM reports WHERE user_id=$1 AND reply IS NOT NULL ORDER BY id DESC";
$result = pg_query_params($conn, $query, array($user_id));
?>

<!DOCTYPE html>
<html>
<head>
<style>
body{font-family:Arial;background:#ecf0f1;padding:20px;}
.box{
    background:white;
    padding:15px;
    margin-bottom:10px;
    border-radius:10px;
}
</style>
</head>
<body>

<h2>🔔 Notifications</h2>

<?php if(pg_num_rows($result) > 0){ ?>
    <?php while($row = pg_fetch_assoc($result)){ ?>
        <div class="box">
            <p><b>Message:</b> <?php echo $row['message']; ?></p>
            <p><b>Reply:</b> <?php echo $row['reply']; ?></p>
        </div>
    <?php } ?>
<?php } else { ?>
    <p>No notifications yet</p>
<?php } ?>

</body>
</html>