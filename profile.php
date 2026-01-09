<?php
session_start();
include 'backend/db.php';
$user_id=$_SESSION['user_id'];
if(!isset($user_id)) header("Location: login.php");

$user=$conn->query("SELECT * FROM users WHERE id='$user_id'")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Profile</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container" style="max-width:1100px; margin:4vh auto;">
  <div class="brand">
    <a href="<?php echo $_SESSION['role']=='Admin'?'dashboard-admin.php':'dashboard-employee.php'; ?>" class="brand-link" aria-label="WorkLoom">
      <img src="assets/logo.svg" alt="WorkLoom logo" class="brand-icon" />
      <span class="brand-name">WorkLoom</span>
    </a>
  </div>

  <div class="profile-shell">
    <header class="profile-header">
      <h2>My Profile</h2>
      <div class="profile-actions">
        <button class="btn-ghost" id="editProfileBtn">Edit</button>
        <a href="<?php echo $_SESSION['role']=='Admin'?'dashboard-admin.php':'dashboard-employee.php'; ?>" class="btn-logout">Back</a>
      </div>
    </header>

    <div class="profile-grid">
      <aside class="profile-left">
        <div class="avatar-large"><?php echo strtoupper(substr($user['name'],0,1)); ?></div>
        <h3 class="profile-name"><?php echo htmlspecialchars($user['name']); ?></h3>
        <div class="profile-meta">
          <div><strong>Employee ID</strong></div>
          <div><?php echo htmlspecialchars($user['employee_id']); ?></div>
        </div>
        <div class="profile-meta" style="margin-top:8px;">
          <div><strong>Role</strong></div>
          <div><?php echo htmlspecialchars($user['role']); ?></div>
        </div>
      </aside>

      <main class="profile-right">
        <div class="tabs" role="tablist" aria-label="Profile sections">
          <button class="tab-button active" data-tab="resume" aria-selected="true">Resume</button>
          <button class="tab-button" data-tab="private">Private Info</button>
          <button class="tab-button" data-tab="salary">Salary Info</button>
          <button class="tab-button" data-tab="security">Security</button>
        </div>

        <section class="tab-panel" id="resume">
          <form action="backend/profile_process.php" method="POST">
            <input type="hidden" name="section" value="resume">
            <div class="two-cols">
              <label><span>Summary</span>
                <textarea name="summary" rows="6" placeholder="A short professional summary..."><?php echo htmlspecialchars($user['summary'] ?? ''); ?></textarea>
              </label>
              <div></div>
            </div>
            <div class="panel-actions"><button class="primary-btn" type="submit">Save</button></div>
          </form>
        </section>

        <section class="tab-panel hidden" id="private">
          <form action="backend/profile_process.php" method="POST">
            <input type="hidden" name="section" value="private">
            <div class="two-cols">
              <label><span>Full name</span>
                <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>">
              </label>
              <label><span>Date of Birth</span>
                <input type="date" name="dob" value="<?php echo htmlspecialchars($user['dob'] ?? ''); ?>">
              </label>

              <label><span>Email</span>
                <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>">
              </label>
              <label><span>Phone</span>
                <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
              </label>

              <label><span>Address</span>
                <input type="text" name="address" value="<?php echo htmlspecialchars($user['address'] ?? ''); ?>">
              </label>
              <label><span>Nationality</span>
                <input type="text" name="nationality" value="<?php echo htmlspecialchars($user['nationality'] ?? ''); ?>">
              </label>

              <label><span>Gender</span>
                <select name="gender">
                  <option value="">Select</option>
                  <option value="Male" <?php echo (isset($user['gender']) && $user['gender']=='Male')?'selected':''; ?>>Male</option>
                  <option value="Female" <?php echo (isset($user['gender']) && $user['gender']=='Female')?'selected':''; ?>>Female</option>
                  <option value="Other" <?php echo (isset($user['gender']) && $user['gender']=='Other')?'selected':''; ?>>Other</option>
                </select>
              </label>
              <label><span>Marital Status</span>
                <input type="text" name="marital_status" value="<?php echo htmlspecialchars($user['marital_status'] ?? ''); ?>">
              </label>

            </div>
            <div class="panel-actions"><button class="primary-btn" type="submit">Save</button></div>
          </form>
        </section>

        <section class="tab-panel hidden" id="salary">
          <form action="backend/profile_process.php" method="POST">
            <input type="hidden" name="section" value="salary">
            <div class="two-cols">
              <label><span>Bank account number</span>
                <input type="text" name="bank_account" value="<?php echo htmlspecialchars($user['bank_account'] ?? ''); ?>">
              </label>
              <label><span>Bank name</span>
                <input type="text" name="bank_name" value="<?php echo htmlspecialchars($user['bank_name'] ?? ''); ?>">
              </label>

              <label><span>IFSC / SWIFT</span>
                <input type="text" name="ifsc" value="<?php echo htmlspecialchars($user['ifsc'] ?? ''); ?>">
              </label>
              <label><span>PAN / Tax ID</span>
                <input type="text" name="tax_id" value="<?php echo htmlspecialchars($user['tax_id'] ?? ''); ?>">
              </label>

            </div>
            <div class="panel-actions"><button class="primary-btn" type="submit">Save</button></div>
          </form>
        </section>

        <section class="tab-panel hidden" id="security">
          <form action="backend/profile_process.php" method="POST">
            <input type="hidden" name="section" value="security">
            <label><span>Change password</span>
              <input type="password" name="password" placeholder="New password">
            </label>
            <div class="panel-actions"><button class="primary-btn" type="submit">Update password</button></div>
          </form>
        </section>

      </main>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
  var tabs = document.querySelectorAll('.tab-button');
  var panels = document.querySelectorAll('.tab-panel');
  tabs.forEach(function(tab){
    tab.addEventListener('click', function(){
      tabs.forEach(function(t){ t.classList.remove('active'); t.setAttribute('aria-selected','false'); });
      panels.forEach(function(p){ p.classList.add('hidden'); });
      tab.classList.add('active');
      tab.setAttribute('aria-selected','true');
      document.getElementById(tab.dataset.tab).classList.remove('hidden');
    });
  });

  var editBtn = document.getElementById('editProfileBtn');
  if(editBtn){
    editBtn.addEventListener('click', function(){
      var inputs = document.querySelectorAll('.profile-right input, .profile-right select, .profile-right textarea');
      var readOnly = editBtn.dataset.editing === '1';
      if(!readOnly){
        inputs.forEach(function(i){ i.removeAttribute('disabled'); });
        editBtn.textContent = 'Cancel';
        editBtn.dataset.editing = '1';
      }else{
        inputs.forEach(function(i){ i.setAttribute('disabled','disabled'); });
        editBtn.textContent = 'Edit';
        editBtn.dataset.editing = '0';
      }
    });
    // set inputs disabled by default
    var inputs = document.querySelectorAll('.profile-right input, .profile-right select, .profile-right textarea');
    inputs.forEach(function(i){ i.setAttribute('disabled','disabled'); });
    editBtn.dataset.editing = '0';
  }
});
</script>
</body>
</html>
