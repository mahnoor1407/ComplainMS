
<?php
$host = "sql203.infinityfree.com";
$username = "if0_43721234";
$password = "YOUR_DATABASE_PASSWORD";
$database = "if0_43721234_university_complaints";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
