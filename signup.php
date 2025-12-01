<?php
include "db.php";
session_start();
$msg = "";
if (isset($_POST["signup"])) {
    $u = $_POST["username"];
    $e = $_POST["email"];
    $p = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $r = $_POST["role"];

    $sql = "INSERT INTO users (username,email,password,role)
            VALUES ('$u','$e','$p','$r')";
    if ($conn->query($sql)) {
        $msg = "Account created. You can login now.";
    } else {
        $msg = "Username already exists or error.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Sign Up</title>
</head>
<body>

<div class="header-simple">RE:corps
</div>

<div class="login-container">
    <h2 style="text-align:center;">Create Account</h2>

    <?php if ($msg): ?>
        <p style="font-size:14px;"><?=$msg?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Choose username" required>
        <input type="email" name="email" placeholder="Your email" required>
        <input type="password" name="password" placeholder="Choose password" required>

        <select name="role">
            <option value="student">Student</option>
            <option value="teacher">Teacher</option>
        </select>

        <button type="submit" name="signup">Sign Up</button>
    </form>

    <p style="text-align:center; margin-top:10px; font-size:14px;">
        Already have an account? <a href="login.php" style="color:#2563eb;">Login</a>
    </p>
</div>

<script src="app.js"></script>
</body>
</html>
