<?php
session_start();

// 🔒 Session check
if (!isset($_SESSION['username'])) {
  header("Location: index.php");
  exit;
}

// Optional: Session timeout (Advanced)
$timeout_duration = 300; // 5 minutes
if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time']) > $timeout_duration) {
  session_unset();
  session_destroy();
  header("Location: index.php?timeout=1");
  exit;
}

// Refresh session time
$_SESSION['login_time'] = time();

$username = $_SESSION['username'];
$role = $_SESSION['role'];
?>

<!DOCTYPE html>
<html>
<head>
  <title>Dashboard</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f5f7fa;
      text-align: center;
      padding-top: 80px;
    }
    .card {
      background: white;
      width: 400px;
      margin: auto;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      padding: 25px;
    }
    h2 { color: #007bff; }
    .logout-btn {
      display: inline-block;
      background: #dc3545;
      color: white;
      padding: 10px 20px;
      text-decoration: none;
      border-radius: 6px;
      margin-top: 15px;
    }
    .logout-btn:hover {
      background: #b52a37;
    }
    .role {
      background: #e9ecef;
      display: inline-block;
      padding: 6px 12px;
      border-radius: 6px;
      color: #555;
    }
  </style>
</head>
<body>
  <div class="card">
    <h2>🎉 Welcome, <?= htmlspecialchars($username) ?>!</h2>
    <p class="role">Role: <?= htmlspecialchars($role) ?></p>

    <?php if ($role == "admin"): ?>
      <p>You have admin access. You can view all users and manage events.</p>
    <?php else: ?>
      <p>You have user access. You can view your profile and updates.</p>
    <?php endif; ?>

    <a href="logout.php" class="logout-btn">🚪 Logout</a>
  </div>
</body>
</html>
