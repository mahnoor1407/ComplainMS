<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['assign_id'], $_POST['faculty_id'])) {
    $assign_id = intval($_POST['assign_id']);
    $faculty_id = intval($_POST['faculty_id']);
    $stmt = $conn->prepare("UPDATE complaints SET faculty_id=?, status='pending' WHERE id=?");
    $stmt->bind_param("ii", $faculty_id, $assign_id);
    $stmt->execute();
    header("Location: admin_dashboard.php");
    exit;
}

if (isset($_GET['action'], $_GET['id']) && $_GET['action'] == 'delete') {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("DELETE FROM complaints WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: admin_dashboard.php");
    exit;
}

$result = $conn->query("
    SELECT c.id, c.title, c.description, c.status, c.reply, c.faculty_id, u.name AS student_name
    FROM complaints c
    JOIN users u ON c.user_id = u.id
    ORDER BY c.id DESC
");

$faculty_result = $conn->query("SELECT id, name FROM users WHERE role='faculty'");
$faculties = [];
while ($f = $faculty_result->fetch_assoc()) {
    $faculties[$f['id']] = $f['name'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --navy: #14213d;
      --blue: #1d4ed8;
      --gold: #f4b740;
      --mist: #eef2f8;
    }
    body {
      background: var(--mist);
      font-family: "Source Sans 3", system-ui, sans-serif;
    }
    .navbar { background: var(--navy); }
    h1 { color: var(--navy); font-weight: 700; }
    .panel {
      background: #fff;
      border-top: 5px solid var(--gold);
      border-radius: 14px;
      box-shadow: 0 10px 30px rgba(20, 33, 61, 0.1);
      padding: 20px;
    }
    .table thead th {
      color: var(--navy);
      border-bottom: 2px solid var(--navy);
      white-space: nowrap;
    }
    .table td { padding-top: 14px; padding-bottom: 14px; }
    .text-cell {
      min-width: 220px;
      overflow-wrap: anywhere;
    }
    .assign-form { min-width: 250px; }
    .form-select:focus {
      border-color: var(--blue);
      box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.2);
    }
  </style>
</head>
<body>

<nav class="navbar navbar-dark">
  <div class="container-xxl">
    <a class="navbar-brand fw-bold" href="admin_dashboard.php">ComplaintMS</a>
    <div class="d-flex align-items-center gap-3">
      <span class="navbar-text d-none d-sm-inline">Welcome, Admin</span>
      <a class="btn btn-outline-light btn-sm" href="logout.php">Logout</a>
    </div>
  </div>
</nav>

<main class="container-xxl py-4 py-md-5">
  <h1 class="h2 mb-4">All complaints</h1>

  <section class="panel">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead>
          <tr>
            <th>ID</th>
            <th>Student</th>
            <th>Title</th>
            <th>Description</th>
            <th>Status</th>
            <th>Faculty</th>
            <th>Reply</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($result->num_rows === 0): ?>
          <tr>
            <td colspan="8" class="text-center text-muted">No complaints have been submitted yet.</td>
          </tr>
          <?php endif; ?>

          <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td class="text-muted"><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['student_name']) ?></td>
            <td class="fw-semibold"><?= htmlspecialchars($row['title']) ?></td>
            <td class="text-cell"><?= htmlspecialchars($row['description']) ?></td>
            <td>
              <?php if ($row['status'] == 'complete'): ?>
                <span class="badge rounded-pill bg-success">Resolved</span>
              <?php elseif ($row['status'] == 'working'): ?>
                <span class="badge rounded-pill bg-warning text-dark">Working</span>
              <?php else: ?>
                <span class="badge rounded-pill bg-danger">Pending</span>
              <?php endif; ?>
            </td>
            <td>
              <?php if (!$row['faculty_id']): ?>
              <form method="post" class="assign-form d-flex gap-2">
                <input type="hidden" name="assign_id" value="<?= $row['id'] ?>">
                <select name="faculty_id" class="form-select form-select-sm" aria-label="Faculty" required>
                  <option value="">Select faculty</option>
                  <?php foreach ($faculties as $id => $name): ?>
                  <option value="<?= $id ?>"><?= htmlspecialchars($name) ?></option>
                  <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-sm btn-primary">Assign</button>
              </form>
              <?php else: ?>
                <?= htmlspecialchars($faculties[$row['faculty_id']] ?? 'Unknown') ?>
              <?php endif; ?>
            </td>
            <td class="text-cell"><?= htmlspecialchars($row['reply'] ?? '--') ?></td>
            <td>
              <a href="admin_dashboard.php?action=delete&id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this complaint?')">Delete</a>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </section>
</main>

</body>
</html>