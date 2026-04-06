<?php
session_start();
include '../config/db.php';

// fetch all reports
$result = pg_query($conn, "SELECT * FROM reports");

if(isset($_POST['reply'])){
    $id = $_POST['id'];
    $reply = $_POST['reply_text'];

    pg_query($conn, 
    "UPDATE reports SET reply='$reply' WHERE id='$id'");

    header("Location: admin.php");
}
?>

<h2>Admin Panel</h2>

<?php while($row = pg_fetch_assoc($result)){ ?>
    <div style="border:1px solid black; margin:10px; padding:10px;">
        <p><b>User ID:</b> <?php echo $row['user_id']; ?></p>
        <p><b>Message:</b> <?php echo $row['message']; ?></p>

        <p><b>Reply:</b> <?php echo $row['reply']; ?></p>

        <form method="POST">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            <input type="text" name="reply_text" placeholder="Write reply">
            <button name="reply">Send Reply</button>
        </form>
    </div>
<?php } ?>