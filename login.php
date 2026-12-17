<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'student') {
                header("Location: student_dashboard.php");
            } elseif ($user['role'] === 'faculty') {
                header("Location: faculty_dashboard.php");
            } elseif ($user['role'] === 'admin') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: index.php");
            }
            exit;
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "No account found with that email.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - Complaint Management System</title>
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
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      background: var(--mist);
      font-family: "Source Sans 3", system-ui, sans-serif;
    }
    .navbar, .footer { background: var(--navy); }
    main {
      flex: 1;
      display: flex;
      align-items: center;
      padding: 40px 0;
    }
    .login-card {
      max-width: 820px;
      margin: 0 auto;
      background: #fff;
      border-radius: 14px;
      overflow: hidden;
      box-shadow: 0 18px 45px rgba(20, 33, 61, 0.14);
    }
    .login-intro {
      background: linear-gradient(160deg, var(--navy), var(--blue-dark));
      border-left: 6px solid var(--gold);
      color: #fff;
      padding: 40px 32px;
    }
    .login-intro h1 {
      font-size: 2rem;
      font-weight: 700;
      line-height: 1.2;
    }
    .login-intro p { color: #d6def0; }
    .login-form { padding: 40px 36px; }
    .login-form h2 {
      color: var(--navy);
      font-weight: 700;
    }
    .form-control {
      padding: 11px 14px;
      border-radius: 8px;
    }
    .form-control:focus,
    .form-check-input:focus {
      border-color: var(--blue);
      box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.2);
    }
    .form-check-input:checked {
      background-color: var(--blue);
      border-color: var(--blue);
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
    a { color: var(--blue); }
    .footer {
      color: #d6def0;
      padding: 16px;
      text-align: center;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">ComplaintMS</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="signup.php">Sign Up</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact Us</a></li>
      </ul>
    </div>
  </div>
</nav>

<main>
  <div class="container">
    <div class="row g-0 login-card">
      <div class="col-md-5 login-intro d-flex flex-column justify-content-center">
        <h1>Complaint Management System</h1>
        <p class="mb-0">One place for students, faculty and administrators to handle complaints.</p>
      </div>

      <div class="col-md-7 login-form">
        <h2>Welcome back</h2>
        <p class="text-muted mb-4">Log in to your account to continue.</p>

        <?php if (!empty($error)): ?>
          <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="login.php" method="post">
          <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="you@example.com" autocomplete="email" required>
          </div>
          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" autocomplete="current-password" required>
          </div>
          <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="remember" name="remember">
            <label class="form-check-label" for="remember">Remember me</label>
          </div>
          <button type="submit" class="btn btn-custom w-100">Log in</button>
        </form>

        <p class="mt-4 mb-0 text-center">
          Don't have an account? <a href="signup.php">Sign up here</a>
        </p>
      </div>
    </div>
  </div>
</main>

<footer class="footer">
  &copy; <?= date('Y'); ?> Complaint Management System. All rights reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>