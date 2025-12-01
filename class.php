<?php
require 'config.php';
$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM classes WHERE id=?');
$stmt->execute([$id]);
$c = $stmt->fetch();
if (!$c) { header('Location: index.php'); exit; }
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= esc($c['title']) ?></title>
<link rel="stylesheet" href="style.css"> <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="top small"><div class="logo">MY<span class="accent">CLASS/span></div></header>
<main class="container">
<h1><?= esc($c['title']) ?></h1>
<p><?= esc($c['description']) ?></p>
<p>Instructor: <?= esc($c['teacher']) ?></p>
<a href="dashboard.php">Back:</a>
</main>
</body>
</html>