<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="flower">🌸🌷🌼</div>
    <h2>Welcome, <?php echo $_SESSION['student_id']; ?> 💖</h2>

    <div class="nav">
        <a href="preference.php">Theme 🌸</a>
        <a href="logout.php">Logout 💔</a>
    </div>

    <p style="text-align:center">
        You are successfully logged in 🎉✨
    </p>
</div>

</body>
</html>