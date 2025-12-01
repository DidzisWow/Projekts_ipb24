<?php
include "db.php";
session_start();
$error = "";
if (isset($_POST["login"])) {
    $u = $_POST["username"];
    $p = $_POST["password"];

    $sql = "SELECT * FROM users WHERE username='$u'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        if (password_verify($p, $user["password"])) {
            $_SESSION["id"] = $user["id"];
            $_SESSION["username"] = $user["username"];
            $_SESSION["role"] = $user["role"];
            $_SESSION["email"] = $user["email"];
            header("Location: home.php");
            exit;
        }
    }
    $error = "Wrong username or password.";
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Login</title>
</head>
<body>

<div class="header-simple">eKlāse Lite</div>

<div class="login-container">
    <h2 style="text-align:center;">Login</h2>

    <?php if ($error): ?>
        <p style="color:#b91c1c; font-size:14px;"><?=$error?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>

    <p style="text-align:center; margin-top:10px; font-size:14px;">
        No account? <a href="signup.php" style="color:#2563eb;">Sign up</a><br>
        <a href="forgot_password.php" style="color:#2563eb;">Forgot password?</a>
    </p>
</div>

<script src="app.js"></script>
</body>
</html>
