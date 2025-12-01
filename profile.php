<?php
session_start();
include "db.php";
if (!isset($_SESSION["id"])) { header("Location: login.php"); exit; }

$id = $_SESSION["id"];
$res = $conn->query("SELECT * FROM users WHERE id=$id");
$user = $res->fetch_assoc();

$uploadMessage = "";

if (isset($_POST["upload"]) && isset($_FILES["avatar"])) {
    $file = $_FILES["avatar"];
    if ($file["error"] === UPLOAD_ERR_OK) {
        $ext = pathinfo($file["name"], PATHINFO_EXTENSION);
        $ext = strtolower($ext);
        if (in_array($ext, ["jpg","jpeg","png"])) {
            if (!is_dir("uploads")) mkdir("uploads");
            $target = "uploads/profile_" . $id . ".jpg";
            move_uploaded_file($file["tmp_name"], $target);
            $uploadMessage = "Profile picture updated.";
        } else {
            $uploadMessage = "Only JPG or PNG allowed.";
        }
    } else {
        $uploadMessage = "Error uploading file.";
    }
}

$profilePath = "uploads/profile_" . $id . ".jpg";
$hasPic = file_exists($profilePath);
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Profile</title>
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
            <div>Profile</div>
        </div>
        <div class="content">
            <div class="card profile-box">
                <?php if ($hasPic): ?>
                    <img src="<?=$profilePath?>" class="profile-pic" alt="Profile picture">
                <?php else: ?>
                    <div class="profile-pic"></div>
                <?php endif; ?>
                <div>
                    <h3><?= $user["username"]; ?></h3>
                    <p class="text-muted">Email: <?= $user["email"]; ?></p>
                    <p class="text-muted">Role: <?= $user["role"]; ?></p>
                </div>
            </div>

            <div class="card">
                <div class="title">Upload profile picture</div>
                <?php if ($uploadMessage): ?>
                    <p style="font-size:14px;"><?=$uploadMessage?></p>
                <?php endif; ?>
                <form method="POST" enctype="multipart/form-data">
                    <input type="file" name="avatar" required>
                    <button type="submit" name="upload">Upload</button>
                </form>
            </div>
        </div>
    </main>
</div>

<script src="app.js"></script>
</body>
</html>