
<?php
include 'db_connect.php';

$name = "Test Faculty";
$email = "faculty@test.com";
$password = "Faculty123";
$role = "faculty";

$check = $conn->prepare(
    "SELECT id FROM users WHERE email = ?"
);
$check->bind_param("s", $email);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    echo "Faculty account already exists!";
} else {
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare(
        "INSERT INTO users (name, email, password, role, created_at)
         VALUES (?, ?, ?, ?, NOW())"
    );

    $stmt->bind_param(
        "ssss", $name, $email, $hash, $role
    );

    if ($stmt->execute()) {
        echo "Faculty account created successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}

$check->close();
$conn->close();
?>
