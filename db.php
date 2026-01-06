<?php
/* ===== Database Configuration ===== */
$host = "localhost";
$username = "np03cs4a240065";
$password = "EWjMYaM49T";
$database = "np03cs4a240065";


// $host = "localhost";
// $username = "root";
// $password = "";
// $database = "student_portal";

/* ===== Create Connection ===== */
$conn = new mysqli($host, $username, $password, $database);

/* ===== Check Connection ===== */
if ($conn->connect_error) {
    die("❌ Database connection failed: " . $conn->connect_error);
}

/* ===== Optional: Set Charset ===== */
$conn->set_charset("utf8");
?>