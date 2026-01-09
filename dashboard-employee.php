<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role']!='Employee') header("Location: login.php");
include 'backend/db.php';
$user_id=$_SESSION['user_id'];
$user=$conn->query("SELECT * FROM users WHERE id='$user_id'")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Employee Dashboard</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="app-shell">
  <aside class="sidebar">
    <div>
      <a href="dashboard-employee.php" class="brand-sidebar">
        <div class="brand-icon-circle">W</div>
        <span class="brand-text">WorkLoom</span>
      </a>

      <nav class="nav" aria-label="Main navigation">
        <a class="nav-item active" href="dashboard-employee.php"><span class="nav-icon">🏠</span> <span class="nav-label">Dashboard</span></a>
        <a class="nav-item" href="profile.php"><span class="nav-icon">👤</span> <span class="nav-label">Profile</span></a>
        <a class="nav-item" href="attendance.php"><span class="nav-icon">📅</span> <span class="nav-label">Attendance</span></a>
        <a class="nav-item" href="leave.php"><span class="nav-icon">🧾</span> <span class="nav-label">Leave</span></a>
        <a class="nav-item" href="payroll.php"><span class="nav-icon">💵</span> <span class="nav-label">Payroll</span></a>
      </nav>
    </div>

    <div class="sidebar-bottom">
      <div class="user-card">
        <div class="avatar"><?php echo strtoupper(substr($user['name'],0,1)); ?></div>
        <div class="user-info">
          <div class="user-name"><?php echo $user['name']; ?></div>
          <div class="user-role"><?php echo $user['role']; ?></div>
        </div>
      </div>
      <a class="btn-logout" href="logout.php">Log out</a>
    </div>
  </aside>

  <main class="main-content">
    <header class="page-header">
      <h1>Dashboard</h1>
      <p class="subtitle">Welcome back, <?php echo $user['name']; ?>. Here's what's happening today.</p>
    </header>

    <section class="metrics-grid">
      <div class="metric card">
        <div class="metric-title">Total Attendance</div>
        <div class="metric-value">100%</div>
        <div class="metric-note">You are present today</div>
      </div>

      <div class="metric card">
        <div class="metric-title">Leave Balance</div>
        <div class="metric-value">12 Days</div>
        <div class="metric-note">Remaining this year</div>
      </div>

      <div class="metric card">
        <div class="metric-title">Pending Requests</div>
        <div class="metric-value">1</div>
        <div class="metric-note">Requires attention</div>
      </div>

      <div class="metric card">
        <div class="metric-title">Team Members</div>
        <div class="metric-value">12</div>
        <div class="metric-note">Active in your department</div>
      </div>
    </section>

    <section class="two-col">
      <div class="card activity-card">
        <h3>Recent Activity</h3>
        <ul class="activity-list">
          <li>
            <span class="badge">P</span>
            <div class="activity-content">
              <strong>Checked In</strong>
              <small>2023-10-25 at 09:00 AM</small>
            </div>
            <span class="status small">present</span>
          </li>
          <li>
            <span class="badge">P</span>
            <div class="activity-content">
              <strong>Checked In</strong>
              <small>2023-10-26 at 09:15 AM</small>
            </div>
            <span class="status small">present</span>
          </li>
          <li>
            <span class="badge">A</span>
            <div class="activity-content">
              <strong>Absent</strong>
              <small>2023-10-27 at 09:00 AM</small>
            </div>
            <span class="status small">half-day</span>
          </li>
          <li>
            <span class="badge">P</span>
            <div class="activity-content">
              <strong>Checked In</strong>
              <small>2023-10-25 at 08:45 AM</small>
            </div>
            <span class="status small">present</span>
          </li>
        </ul>
      </div>

      <div class="card requests-card">
        <h3>Leave Requests</h3>
        <ul class="requests-list">
          <li>
            <div>
              <strong>Sarah Chen</strong>
              <small>sick • 2023-11-01</small>
            </div>
            <span class="pill green">Approved</span>
          </li>
          <li>
            <div>
              <strong>James Wilson</strong>
              <small>paid • 2023-12-20</small>
            </div>
            <span class="pill yellow">Pending</span>
          </li>
        </ul>
      </div>
    </section>

  </main>
</div>

</body>
</html>

