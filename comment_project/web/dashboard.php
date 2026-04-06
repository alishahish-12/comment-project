<?php
include("../config/db.php");
session_start();

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

$query = "SELECT * FROM reports WHERE user_id=$1 ORDER BY id DESC";
$result = pg_query_params($conn, $query, array($user_id));

$count_query = "SELECT COUNT(*) FROM reports WHERE user_id=$1 AND reply IS NOT NULL";
$count_result = pg_query_params($conn, $count_query, array($user_id));
$count = pg_fetch_result($count_result, 0, 0);
?>

<!DOCTYPE html>
<html>
<head>
<style>
body{margin:0;font-family:Arial;display:flex;}
.sidebar{
    width:220px;
    height:100vh;
    background:#2c3e50;
    color:white;
    padding:20px;
}
.sidebar a{
    display:block;
    color:white;
    padding:10px;
    text-decoration:none;
}
.sidebar a:hover{background:#34495e;}

.main{
    flex:1;
    padding:20px;
    background:#ecf0f1;
}

.card{
    background:white;
    padding:15px;
    margin-bottom:10px;
    border-radius:10px;
}
</style>
</head>

<body>

<div class="sidebar">
<h2>Menu</h2>
<a href="dashboard.php">🏠 Dashboard</a>
<a href="report.php">📩 Send Report</a>
<a href="notifications.php">🔔 Notifications (<?php echo $count; ?>)</a>
<a href="logout.php">🚪 Logout</a>
</div>

<div class="main">
<h2>Welcome <?php echo $username; ?></h2>
<h3>Your Reports</h3>

<?php while($row = pg_fetch_assoc($result)){ ?>
<div class="card">
<p><b>Message:</b> <?php echo $row['message']; ?></p>
<p><b>Reply:</b> <?php echo $row['reply'] ? $row['reply'] : 'No reply yet'; ?></p>
</div>
<?php } ?>

</div>

</body>
</html>