<?php
session_start();
include "db.php";
if (!isset($_SESSION["id"])) { header("Location: login.php"); exit; }

$user_id = $_SESSION["id"];
$role = $_SESSION["role"];

if (isset($_POST["add"]) && $role == "teacher") {
    $title = $_POST["title"];
    $desc = $_POST["description"];
    $due = $_POST["due_date"];
    $conn->query("INSERT INTO homework (title,description,due_date,user_id)
                  VALUES ('$title','$desc','$due',$user_id)");
    header("Location: homework.php");
    exit;
}

if (isset($_POST["submit_hw"]) && $role == "student") {
    $hid = (int)$_POST["homework_id"];
    if (!empty($_FILES["file"]["name"])) {
        if (!is_dir("uploads")) mkdir("uploads");
        if (!is_dir("uploads/homework")) mkdir("uploads/homework");

        $ext = pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);
        $ext = strtolower($ext);
        $target = "uploads/homework/hw_" . $hid . "_user_" . $user_id . "." . $ext;
        if (move_uploaded_file($_FILES["file"]["tmp_name"], $target)) {
            $conn->query("INSERT INTO homework_submissions (homework_id,student_id,file_path)
                          VALUES ($hid,$user_id,'$target')");
        }
    }
    header("Location: homework.php");
    exit;
}

$res = $conn->query("SELECT h.*, u.username FROM homework h LEFT JOIN users u ON h.user_id=u.id ORDER BY due_date ASC");
$homeworks = [];
while ($row = $res->fetch_assoc()) { $homeworks[] = $row; }

if ($role == "teacher") {
    $subRes = $conn->query("SELECT s.*, h.title, u.username FROM homework_submissions s
                            JOIN homework h ON s.homework_id=h.id
                            JOIN users u ON s.student_id=u.id
                            ORDER BY submitted_at DESC");
} else {
    $subRes = $conn->query("SELECT s.*, h.title FROM homework_submissions s
                            JOIN homework h ON s.homework_id=h.id
                            WHERE s.student_id=$user_id
                            ORDER BY submitted_at DESC");
}
$subs = [];
while ($row = $subRes->fetch_assoc()) { $subs[] = $row; }
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Homework</title>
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
            <div>Homework</div>
        </div>
        <div class="content">
            <?php if ($role == "teacher"): ?>
                <div class="card">
                    <div class="title">Add homework</div>
                    <form method="POST">
                        <input name="title" placeholder="Title" required>
                        <textarea name="description" placeholder="Description"></textarea>
                        <input type="date" name="due_date">
                        <button name="add">Save</button>
                    </form>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="title">Homework list</div>
                <div class="homework-list">
                    <?php foreach ($homeworks as $h): ?>
                        <div class="card homework-card">
                            <strong>📝 <?=$h["title"]?></strong><br>
                            <div class="homework-meta">
                                Due: <?=$h["due_date"] ?: "no date"?> · Teacher: <?= $h["username"] ?: "Unknown" ?>
                            </div>
                            <p style="margin-top:6px;"><?=$h["description"]?></p>
                        </div>
                    <?php endforeach; ?>
                    <?php if (empty($homeworks)): ?>
                        <p class="text-muted">No homework yet.</p>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ($role == "student" && !empty($homeworks)): ?>
                <div class="card">
                    <div class="title">Submit homework file</div>
                    <form method="POST" enctype="multipart/form-data">
                        <select name="homework_id" required>
                            <option value="">Choose homework</option>
                            <?php foreach ($homeworks as $h): ?>
                                <option value="<?=$h["id"]?>"><?=$h["title"]?></option>
                            <?php endforeach; ?>
                        </select>
                        <input type="file" name="file" required>
                        <button name="submit_hw">Upload</button>
                    </form>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="title">Submissions</div>
                <?php if (!empty($subs)): ?>
                    <?php foreach ($subs as $s): ?>
                        <div class="card" style="margin-bottom:8px;">
                            <strong><?=$s["title"]?></strong><br>
                            <?php if ($role == "teacher"): ?>
                                <span class="text-muted">Student: <?=$s["username"]?></span><br>
                            <?php endif; ?>
                            <a href="<?=$s["file_path"]?>" target="_blank">📎 Download file</a><br>
                            <span class="text-muted">Submitted: <?=$s["submitted_at"]?></span>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted">No submissions yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </main>

</div>

<script src="app.js"></script>
</body>
</html>