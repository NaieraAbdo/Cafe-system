<?php
$servername = "localhost";
$username = "root"; // لو عندك اسم مستخدم مختلف اكتبيه
$password = ""; // اتركيه فاضي لو انتي على XAMPP
$dbname = "smart_cafeteria_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>