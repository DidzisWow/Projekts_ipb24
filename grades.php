<?php
session_start();
include "db.php";
if (!isset($_SESSION["id"])) { header("Location: login.php"); exit; }

$user_id = $_SESSION["id"];
$role = $_SESSION["role"];

if (isset($_POST["save"]) && $role == "teacher") {
    $sub = $_POST["subject"];
    $grade = (int)$_POST["grade"];
    $sid = (int)$_POST["student_id"];
    $conn->query("INSERT INTO grades (subject,grade,user_id)
                  VALUES ('$sub',$grade,$sid)");
    header("Location: grades.php");
    exit;
}

if ($role == "student") {
    $res = $conn->query("SELECT * FROM grades WHERE user_id=$user_id");
} else {
    $res = $conn->query("SELECT g.*, u.username FROM grades g LEFT JOIN users u ON g.user_id=u.id");
}
$grades = [];
while ($row = $res->fetch_assoc()) { $grades[] = $row; }
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Grades</title>
</head>
<body>

<div class="app">

    <aside class="sidebar">
        <div class="sidebar-brand">
            <span></span>RE:corps
        </div>
        <nav>
            <a href="home.php">
            <img src="" class="menu-icon">Dashboard
            </a>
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
            <div>Grades</div>
        </div>
        <div class="content">
            <?php if ($role == "teacher"): ?>
                <div class="card">
                    <div class="title">Add grade</div>
                    <form method="POST">
                        <input name="student_id" type="number" placeholder="Student ID" required>
                        <input name="subject" placeholder="Subject" required>
                        <input name="grade" type="number" min="1" max="10" placeholder="Grade" required>
                        <button name="save">Save grade</button>
                    </form>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="title">Grades list</div>
                <table class="table">
                    <tr>
                        <?php if ($role == "teacher"): ?>
                            <th>Student</th>
                        <?php endif; ?>
                        <th>Subject</th>
                        <th>Grade</th>
                    </tr>
                    <?php foreach ($grades as $g): ?>
                        <tr>
                            <?php if ($role == "teacher"): ?>
                                <td><?= isset($g["username"])?$g["username"]:"ID ".$g["user_id"] ?></td>
                            <?php endif; ?>
                            <td><?=$g["subject"]?></td>
                            <td><?=$g["grade"]?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
                <?php if (empty($grades)): ?>
                    <p class="text-muted">No grades yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </main>

</div>

<script src="app.js"></script>
</body>
</html>
