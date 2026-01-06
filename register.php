<?php
include "db.php";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_POST['student_id'];
    $name = $_POST['name'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $check = $conn->prepare("SELECT student_id FROM students WHERE student_id=?");
    $check->bind_param("s", $student_id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $error = "Student ID already exists 🌸 Please choose another one 💖";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO students (student_id, name, password) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("sss", $student_id, $name, $password);
        $stmt->execute();

        header("Location: login.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="flower">🌸🌷🌺</div>
    <h2>Register</h2>

    <?php if ($error): ?>
        <p style="color:#ff1493; text-align:center; font-weight:bold;">
            <?php echo $error; ?>
        </p>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="student_id" placeholder="Student ID" required>
        <input type="text" name="name" placeholder="Name" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Register 💕</button>
    </form>

    <p style="text-align:center">
        Already registered? <a href="login.php">Login 🌸</a>
    </p>
</div>

</body>
</html>