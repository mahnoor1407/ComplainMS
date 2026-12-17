
<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id']) ||
    $_SESSION['role'] !== 'faculty') {
    header("Location: login.php");
    exit;
}

$faculty_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $status = $_POST['status'];
    $reply = trim($_POST['reply']);

    if (in_array($status, ['working', 'complete'], true)) {
        $stmt = $conn->prepare(
            "UPDATE complaints
             SET status = ?, reply = ?
             WHERE id = ? AND faculty_id = ?"
        );

        $stmt->bind_param(
            "ssii", $status, $reply, $id, $faculty_id
        );
        $stmt->execute();
        $stmt->close();
    }

    header("Location: faculty_dashboard.php");
    exit;
}

$stmt = $conn->prepare(
    "SELECT id, title, description, category, status, reply
     FROM complaints
     WHERE faculty_id = ?
     ORDER BY id DESC"
);

$stmt->bind_param("i", $faculty_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Faculty Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark p-3">
    <div class="container">
        <span class="navbar-brand">Faculty Dashboard</span>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
</nav>

<div class="container mt-5">
    <h2>Assigned Complaints</h2>

    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="card p-4 mb-4">
            <h4><?= htmlspecialchars($row['title']) ?></h4>

            <p><b>Category:</b>
                <?= htmlspecialchars($row['category']) ?>
            </p>

            <p><?= htmlspecialchars($row['description']) ?></p>

            <p><b>Current Status:</b>
                <?= htmlspecialchars($row['status']) ?>
            </p>

            <form method="POST">
                <input type="hidden" name="id"
                       value="<?= (int)$row['id'] ?>">

                <label class="form-label">Update Status</label>

                <select name="status" class="form-select mb-3">
                    <option value="working">Working</option>
                    <option value="complete">Complete</option>
                </select>

                <label class="form-label">Reply to Student</label>

                <textarea name="reply" class="form-control mb-3"
                          required><?= htmlspecialchars($row['reply'] ?? '') ?></textarea>

                <button class="btn btn-primary">
                    Update Complaint
                </button>
            </form>
        </div>
    <?php endwhile; ?>
</div>

</body>
</html>