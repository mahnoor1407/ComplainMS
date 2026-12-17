
<?php
include 'db_connect.php';

$name = "Test Admin";
$email = "admin@test.com";
$password = "Admin123";

$hashed_password = password_hash(
    $password,
    PASSWORD_DEFAULT
);

$role = "admin";

$stmt = $conn->prepare(
    "INSERT INTO users (name, email, password, role, created_at)
     VALUES (?, ?, ?, ?, NOW())"
);

$stmt->bind_param(
    "ssss",
    $name,
    $email,
    $hashed_password,
    $role
);

if ($stmt->execute()) {
    echo "Admin account created successfully!";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
