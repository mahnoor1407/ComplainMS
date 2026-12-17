<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit;
}

$student_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['title'], $_POST['description'], $_POST['category'])) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $category = $_POST['category'];

    if (!empty($title) && !empty($description) && !empty($category)) {
        $stmt = $conn->prepare("INSERT INTO complaints (user_id, title, description, category, status) VALUES (?, ?, ?, ?, 'pending')");
        $stmt->bind_param("isss", $student_id, $title, $description, $category);
        $stmt->execute();

        header("Location: student_dashboard.php");
        exit;
    }
}

$stmt = $conn->prepare("SELECT title, status, category FROM complaints WHERE user_id = ? ORDER BY id DESC");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --navy: #14213d;
      --blue: #1d4ed8;
      --blue-dark: #1e40af;
      --gold: #f4b740;
      --mist: #eef2f8;
    }
    body {
      background: var(--mist);
      font-family: "Source Sans 3", system-ui, sans-serif;
    }
    .navbar { background: var(--navy); }
    h1, h2 { color: var(--navy); font-weight: 700; }
    .panel {
      background: #fff;
      border-radius: 14px;
      box-shadow: 0 10px 30px rgba(20, 33, 61, 0.1);
      padding: 28px;
    }
    .panel-form { border-top: 5px solid var(--gold); }
    .form-control, .form-select {
      padding: 10px 14px;
      border-radius: 8px;
    }
    .form-control:focus, .form-select:focus {
      border-color: var(--blue);
      box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.2);
    }
    .btn-custom {
      --bs-btn-color: #fff;
      --bs-btn-bg: var(--blue);
      --bs-btn-hover-color: #fff;
      --bs-btn-hover-bg: var(--blue-dark);
      --bs-btn-active-color: #fff;
      --bs-btn-active-bg: var(--navy);
      --bs-btn-focus-shadow-rgb: 29, 78, 216;
      padding: 11px;
      font-weight: 600;
      border-radius: 8px;
    }
    .table thead th {
      color: var(--navy);
      border-bottom: 2px solid var(--navy);
    }
    .table td { padding-top: 14px; padding-bottom: 14px; }
    .completed-row { --bs-table-bg: #ecfdf3; }
  </style>
</head>
<body>

<nav class="navbar navbar-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">ComplaintMS</a>
    <div class="d-flex align-items-center gap-3">
      <span class="navbar-text d-none d-sm-inline">Welcome, Student</span>
      <a class="btn btn-outline-light btn-sm" href="logout.php">Logout</a>
    </div>
  </div>
</nav>

<main class="container py-4 py-md-5">
  <h1 class="h2 mb-4">Student Dashboard</h1>

  <div class="row g-4 align-items-start">
    <div class="col-lg-5">
      <section class="panel panel-form">
        <h2 class="h4 mb-3">Submit a complaint</h2>
        <form method="post">
          <div class="mb-3">
            <label class="form-label" for="category">Category</label>
            <select name="category" id="category" class="form-select" required>
              <option value="">Select category</option>
              <option value="Academic">Academic</option>
              <option value="Infrastructure">Infrastructure</option>
              <option value="Cleanliness">Cleanliness</option>
              <option value="Technical">Technical</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label" for="title">Title</label>
            <input type="text" class="form-control" id="title" name="title" required>
          </div>
          <div class="mb-3">
            <label class="form-label" for="description">Description</label>
            <textarea class="form-control" id="description" name="description" rows="5" required></textarea>
          </div>
          <button type="submit" class="btn btn-custom w-100">Submit complaint</button>
        </form>
      </section>
    </div>

    <div class="col-lg-7">
      <section class="panel">
        <h2 class="h4 mb-3">Your previous complaints</h2>
        <div class="table-responsive">
          <table class="table align-middle mb-0">
            <thead>
              <tr>
                <th>Title</th>
                <th>Category</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($result->num_rows === 0): ?>
              <tr>
                <td colspan="3" class="text-center text-muted">No complaints yet. Ones you submit will appear here.</td>
              </tr>
              <?php endif; ?>

              <?php while ($row = $result->fetch_assoc()): ?>
              <tr class="<?= $row['status'] == 'complete' ? 'completed-row' : '' ?>">
                <td><?= htmlspecialchars($row['title']) ?></td>
                <td><?= htmlspecialchars($row['category']) ?></td>
                <td>
                  <?php if ($row['status'] == 'complete'): ?>
                    <span class="badge rounded-pill bg-success">Resolved</span>
                  <?php elseif ($row['status'] == 'working'): ?>
                    <span class="badge rounded-pill bg-warning text-dark">Working</span>
                  <?php else: ?>
                    <span class="badge rounded-pill bg-danger">Pending</span>
                  <?php endif; ?>
                </td>
              </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </section>
    </div>
  </div>
</main>

</body>
</html>