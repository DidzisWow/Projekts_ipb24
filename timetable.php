<?php
session_start();
include "db.php";
if (!isset($_SESSION["id"])) { header("Location: login.php"); exit; }

$user_id = $_SESSION["id"];
$res = $conn->query("SELECT * FROM timetable WHERE user_id=$user_id");
$timetable = [];
while ($row = $res->fetch_assoc()) {
    $day = $row["day"];
    if (!isset($timetable[$day])) $timetable[$day] = [];
    $timetable[$day][] = $row;
}
$days_order = ["Monday","Tuesday","Wednesday","Thursday","Friday"];
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Timetable</title>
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
            <div>Timetable</div>
        </div>
        <div class="content">
            <div class="card">
                <div class="title">Weekly timetable</div>
                <div class="timetable-grid">
                    <?php foreach ($days_order as $day): ?>
                        <div class="timetable-day">
                            <h4><?=$day?></h4>
                            <?php if (!empty($timetable[$day])): ?>
                                <?php foreach ($timetable[$day] as $row): ?>
                                    <div>
                                        <b><?=$row["subject"]?></b><br>
                                        <span class="text-muted"><?=$row["start_time"]?> - <?=$row["end_time"]?></span>
                                    </div>
                                    <hr style="border:none;border-top:1px solid #e5e7eb;margin:6px 0;">
                                <?php endforeach; ?>
                            <?php else: ?>
                                <span class="text-muted">No lessons</span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </main>
</div>

<script src="app.js"></script>
</body>
</html>