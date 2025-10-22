<?php
session_start();
if ($_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit();
}

include("db_connect.php");

$name = $_POST['name'];
$email = $_POST['email'];
$teaching = $_POST['teaching'];
$infrastructure = $_POST['infrastructure'];
$comments = $_POST['comments'];

$sql = "INSERT INTO feedback (name, email, teaching, infrastructure, comments)
        VALUES ('$name', '$email', '$teaching', '$infrastructure', '$comments')";

if ($conn->query($sql)) {
    echo "<h2>Thank you for your feedback!</h2>";
    echo "<a href='login.php'>Logout</a>";
} else {
    echo "Error: " . $conn->error;
}
$conn->close();
?>
