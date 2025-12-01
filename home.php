<?php
session_start();
include "db.php";
if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit;
}
$role = $_SESSION["role"];
$username = $_SESSION["username"];
$id = $_SESSION["id"];

$notifRes = $conn->query("SELECT * FROM notifications WHERE user_id IS NULL OR user_id=$id ORDER BY created_at DESC LIMIT 5");
$notifications = [];
while ($row = $notifRes->fetch_assoc()) { $notifications[] = $row; }
$notifCount = count($notifications);
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Dashboard</title>
</head>
<body>

<div class="app">

    <aside class="sidebar">
        <div class="sidebar-brand">
            <span></span>RE:corps
        </div>
        <nav>
            <a href="home.php">Dashboard</a>
            <a href="timetable.php">Timetable</a>
            <a href="homework.php"> Homework</a>
            <a href="grades.php">Grades</a>
            <a href="classes.php">Classes</a>
            <a href="messages.php">Messages</a>
            <a href="profile.php">Profile</a>
            <a href="logout.php">Logout</a>
        </nav>
        <div class="sidebar-bottom">
            <button id="themeToggle"> Toggle dark mode</button>
        </div>
    </aside>

    <main class="main">
        <div class="topbar">
            <div>Dashboard</div>
            <div>
                <?=$username?>
                <span class="role-badge <?=$role=='teacher'?'teacher':'student'?>">
                    <?=$role=='teacher'?' Teacher':' Student'?>
                </span>
                <?php if ($notifCount > 0): ?>
                    <span class="notif-badge"><?=$notifCount?></span>
                <?php endif; ?>
            </div>
        </div>

        <div class="content">
            <div class="card">
                <div class="dashboard-welcome">Welcome, <?=$username?>!</div>
                <p class="text-muted">Here you can see your lessons, homework, grades and messages.</p>
            </div>

            <div class="dashboard-grid">
                <div class="dashboard-card">
                    <span></span>
                    Timetable overview
                </div>
                <div class="dashboard-card">
                    <span></span>
                    Latest homework
                </div>
                <div class="dashboard-card">
                    <span></span>
                    Grade summary
                </div>
            </div>

            <?php if ($notifCount > 0): ?>
                <div class="card">
                    <div class="title">Notifications</div>
                    <?php foreach ($notifications as $n): ?>
                        <div style="margin-bottom:8px;">
                            <b><?=$n["title"]?></b><br>
                            <span class="text-muted" style="font-size:13px;"><?=$n["body"]?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>

</div>

<script src="app.js"></script>
</body>
</html>
