<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    setcookie("theme", $_POST['theme'], time() + (86400 * 30));
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Preference</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="flower">🌺🌷🌸</div>
    <h2>Choose Theme</h2>

    <form method="POST">
        <select name="theme">
            <option value="pink">Pink 🌸</option>
            <option value="light">Light 🤍</option>
            <option value="dark">Dark 🌙</option>
        </select>
        <button type="submit">Save 💖</button>
    </form>
</div>

</body>
</html>