<?php
session_start();
include "db.php";

if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit;
}

?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>RE:corps</title>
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
            <a href="messages.php">Messages</a>
            <a href="classes.php">Classes</a>
            <a href="profile.php">Profile</a>
            <a href="logout.php">Logout</a>
        </nav>
        <div class="sidebar-bottom">
            <button id="themeToggle">Dark mode</button>
        </div>
    </aside>

    <main class="main">
        <div class="topbar">
            <div>Classes</div>
        </div>

        <div class="content">
            <div class="card">
                <div class="title">Classes</div>
                <p>NOTHINGGGGG HASSS BEEENNNN PLACEDDDDDDDD!!!!!</p>
            </div>
        </div>

    </main>

</div>

<script src="app.js"></script>
</body>
</html>