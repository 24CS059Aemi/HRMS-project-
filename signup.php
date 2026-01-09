<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Signup - WorkLoom HRMS</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="auth-page">
  <div class="auth-left">
    <div class="container">
      <div class="brand">
        <a href="index.php" class="brand-link" aria-label="Home - WorkLoom">
          <img src="assets/logo.svg" alt="WorkLoom logo" class="brand-icon" />
          <span class="brand-name">WorkLoom</span>
        </a>
      </div>

      <h2>Create your account</h2>
      <p class="muted">Sign up to access WorkLoom.</p>

      <form action="backend/auth.php" method="POST" class="auth-form">
        <label class="sr-only" for="employee_id">Employee ID</label>
        <input type="text" name="employee_id" id="employee_id" placeholder="Employee ID" required>

        <label class="sr-only" for="name">Full Name</label>
        <input type="text" name="name" id="name" placeholder="Full Name" required>

        <label class="sr-only" for="email">Email</label>
        <input type="email" name="email" id="email" placeholder="Email" required>

        <label class="sr-only" for="password">Password</label>
        <input type="password" name="password" id="password" placeholder="Password" required>

        <select name="role" id="role" required>
          <option value="">Select Role</option>
          <option value="Employee">Employee</option>
          <option value="Admin">Admin</option>
        </select>

        <button type="submit" name="signup" class="primary-btn">Create account</button>
      </form>

      <p class="muted">Already have an account? <a href="login.php">Login</a></p>
    </div>
  </div>

  <aside class="auth-hero" aria-hidden="true">
    <div class="hero-inner">
      <h1>Every workday, perfectly aligned.</h1>
      <p class="hero-sub">Manage attendance, leave, and payroll in one unified platform designed for modern teams who value efficiency.</p>
      <div class="hero-stats" aria-hidden="true">
        <div class="stat"><strong>100+</strong><span>Employees</span></div>
        <div class="stat"><strong>99.9%</strong><span>Uptime</span></div>
      </div>
    </div>
    <div class="hero-visual" aria-hidden="true"></div>
    <div class="hero-card" aria-hidden="true"></div>
  </aside>
</div>
</body>
</html>
