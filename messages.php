<?php
session_start();
include "db.php";
if (!isset($_SESSION["id"])) { header("Location: login.php"); exit; }

$user_id = $_SESSION["id"];


$receiver_id = isset($_GET["user"]) ? (int)$_GET["user"] : 0;


if (isset($_POST["send"]) && $receiver_id > 0) {
    $content = $_POST["content"];
    if ($content !== "") {
        $conn->query("INSERT INTO messages (sender_id,receiver_id,content)
                      VALUES ($user_id,$receiver_id,'$content')");
    }
    header("Location: messages.php?user=".$receiver_id);
    exit;
}


$usersRes = $conn->query("SELECT id,username FROM users WHERE id<>$user_id");
$users = [];
while ($row = $usersRes->fetch_assoc()) { $users[] = $row; }

$messages = [];
if ($receiver_id > 0) {
    $msgRes = $conn->query("SELECT * FROM messages 
                            WHERE (sender_id=$user_id AND receiver_id=$receiver_id)
                               OR (sender_id=$receiver_id AND receiver_id=$user_id)
                            ORDER BY created_at ASC");
    while ($row = $msgRes->fetch_assoc()) { $messages[] = $row; }

    $ru = $conn->query("SELECT username FROM users WHERE id=$receiver_id")->fetch_assoc();
    $receiver_name = $ru ? $ru["username"] : "User ".$receiver_id;
} else {
    $receiver_name = "Select a user";
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Messages</title>
</head>
<body>

<div class="app">

    <aside class="sidebar">
        <div class="sidebar-brand">
            <span></span> RE:corps
        </div>
        <nav>
            <a href="home.php">Dashboard</a>
            <a href="timetable.php">Timetable</a>
            <a href="homework.php">Homework</a>
            <a href="grades.php">Grades</a>
            <a href="classes.php">Classes</a>
            <a href="messages.php">Messages</a>
            <a href="profile.php">Profile</a>
            <a href="logout.php">Logout</a>
        </nav>
        <div class="sidebar-bottom">
            <button id="themeToggle">Toggle dark mode</button>
        </div>
    </aside>

    <main class="main">
        <div class="topbar">
            <div>Messages</div>
        </div>
        <div class="content">
            <div class="card">
                <div class="messages-layout">
                    <div class="messages-users">
                        <b>Users</b><br>
                        <?php foreach ($users as $u): ?>
                            <div style="margin-top:6px;">
                                <a href="messages.php?user=<?=$u["id"]?>" style="text-decoration:none;color:#2563eb;">
                                    💬 <?=$u["username"]?>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div>
                        <b>Chat with: <?=$receiver_name?></b>
                        <div style="margin-top:10px; max-height:300px; overflow-y:auto;">
                            <?php foreach ($messages as $m): ?>
                                <div class="message-bubble <?=$m["sender_id"]==$user_id?'message-me':'message-them'?>">
                                    <?=$m["content"]?><br>
                                    <span class="text-muted" style="font-size:11px;"><?=$m["created_at"]?></span>
                                </div>
                            <?php endforeach; ?>
                            <?php if ($receiver_id == 0): ?>
                                <p class="text-muted">Select a user on the left to start chatting.</p>
                            <?php endif; ?>
                        </div>

                        <?php if ($receiver_id > 0): ?>
                        <form method="POST" style="margin-top:10px;">
                            <textarea name="content" placeholder="Type a message"></textarea>
                            <button name="send">Send</button>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>

</div>

<script src="app.js"></script>
</body>
</html>
