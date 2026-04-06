<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Comments Chat</title>
    <link rel="stylesheet" href="/comment_project/assets/style.css">
</head>
<body>

<div class="header">
    💬 Comments Chat
</div>

<div class="container">

    <!-- CHAT AREA -->
    <div id="comments" class="chat"></div>

    <!-- FORM -->
    <form id="form">
        <input type="hidden" name="report_id" value="1">
        <input type="hidden" name="user_id" value="<?php echo $_SESSION['user']['id']; ?>">
        
        <textarea name="message" placeholder="Write message..." required></textarea>
        <button type="submit">Send</button>
    </form>

</div>

<script>
// CURRENT USER (IMPORTANT)
const currentUserId = <?php echo $_SESSION['user']['id']; ?>;

// LOAD COMMENTS
function load(){
    fetch("../api/get_comments.php?report_id=1")
    .then(res => res.json())
    .then(data => {
        let html = "";

        data.forEach(c => {

            // CHECK: is current user or not
            let type = (c.name === "<?php echo $_SESSION['user']['name']; ?>") ? "user" : "admin";

            html += `
                <div class="msg ${type}">
                    <b>${c.name}</b><br>
                    ${c.message}
                </div>
            `;
        });

        document.getElementById("comments").innerHTML = html;

        // AUTO SCROLL DOWN
        let chat = document.getElementById("comments");
        chat.scrollTop = chat.scrollHeight;
    });
}

// SEND COMMENT
document.getElementById("form").onsubmit = e => {
    e.preventDefault();

    let formData = new FormData(e.target);

    fetch("../api/add_comment.php", {
        method: "POST",
        body: formData
    })
    .then(() => {
        e.target.reset();
        load();
    });
};

// AUTO LOAD
load();

// AUTO REFRESH EVERY 3s (like chat app 🔥)
setInterval(load, 3000);
</script>

</body>
</html>