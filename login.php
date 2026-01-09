<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login - WorkLoom HRMS</title>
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
      <h2>Welcome to Dayflow</h2>
      <p class="muted">Sign in to your account to continue.</p>

      <div class="auth-tabs" role="tablist" aria-label="User type">
      <button class="tab-button active" data-role="employee" aria-selected="true" style="color: black;">
    Employee
</button>

<button class="tab-button" data-role="admin" aria-selected="false" style="color: black;">
    Admin / HR
</button>

      </div>

      <form action="backend/auth.php" method="POST" class="auth-form">
        <input type="hidden" name="role" value="employee" id="roleInput">
        <label class="sr-only" for="email">Email or Employee ID</label>
        <input type="email" name="email" id="email" placeholder="Email or Employee ID" required>
        <label class="sr-only" for="password">Password</label>
        <div class="pw-field">
          <input type="password" name="password" id="password" placeholder="Password" required>
          <button type="button" class="pw-toggle" id="pwToggle" aria-pressed="false" aria-label="Show password">Show</button>
        </div>
        <button type="submit" name="login" class="primary-btn" id="submitBtn">Sign In as Employee</button>
      </form>

      

      <div class="social-row">
       
      </div>

      <p class="muted">Don't have an account? <a href="signup.php">Contact HR</a></p>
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
  </aside>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
  var logo = document.querySelector('.brand-link');
  if(logo){
    logo.addEventListener('click', function(e){
      e.preventDefault();
      document.body.classList.toggle('brand-activated');
      logo.classList.add('clicked');
      setTimeout(function(){ window.location.href = logo.href; }, 220);
    });
  }

  // Role tabs
  var tabs = document.querySelectorAll('.tab-button');
  var roleInput = document.getElementById('roleInput');
  var submitBtn = document.getElementById('submitBtn');
  if(tabs && roleInput && submitBtn){
    tabs.forEach(function(tab){
      tab.addEventListener('click', function(){
        tabs.forEach(function(t){ t.classList.remove('active'); t.setAttribute('aria-selected','false'); });
        tab.classList.add('active');
        tab.setAttribute('aria-selected','true');
        var role = tab.dataset.role;
        roleInput.value = role;
        submitBtn.textContent = role === 'employee' ? 'Sign In as Employee' : 'Sign In as Admin / HR';
      });
    });
  }

  // Password show / hide toggle
  var pwInput = document.getElementById('password');
  var pwToggle = document.getElementById('pwToggle');
  if(pwInput && pwToggle){
    pwToggle.addEventListener('click', function(){
      var isPwd = pwInput.getAttribute('type') === 'password';
      pwInput.setAttribute('type', isPwd ? 'text' : 'password');
      pwToggle.setAttribute('aria-pressed', String(isPwd));
      pwToggle.textContent = isPwd ? 'Hide' : 'Show';
    });
  }

});
</script>
</body>
</html>
