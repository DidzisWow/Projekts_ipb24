<?php
include "db.php";
session_start();

$msg = "";
if (isset($_POST["reset"])) {
    $username = $_POST["username"];
    $res = $conn->query("SELECT * FROM users WHERE username='$username'");
    if ($res->num_rows == 1) {
        $user = $res->fetch_assoc();
        $uid = $user["id"];
        $token = bin2hex(random_bytes(16));
        $conn->query("INSERT INTO password_resets (user_id,token) VALUES ($uid,'$token')");
        $link = "reset_password.php?token=".$token;
        $msg = "Reset link (for demo): <a href='$link'>$link</a>";
    } else {
        $msg = "User not found.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Forgot password</title>
</head>
<body>

<div class="header-simple">RE:corps</div>

<div class="login-container">
    <h2 style="text-align:center;">Forgot password</h2>
    <?php if ($msg): ?>
        <p style="font-size:14px;"><?=$msg?></p>
    <?php endif; ?>
    <form method="POST">
        <input name="username" placeholder="Enter your username" required>
        <button name="reset">Get reset link</button>
    </form>
    <p style="text-align:center; margin-top:10px; font-size:14px;">
        <a href="login.php" style="color:#2563eb;">Back to login</a>
    </p>
</div>

</body>
</html>

