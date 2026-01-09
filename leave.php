<?php
session_start();
include 'backend/db.php';
$user_id=$_SESSION['user_id'];
$role=$_SESSION['role'];
if(!isset($user_id)) header("Location: login.php");

if($role=='Employee'){
    $leaves=$conn->query("SELECT * FROM leaves WHERE user_id='$user_id' ORDER BY start_date DESC");
}else{
    $leaves=$conn->query("SELECT l.*, u.name FROM leaves l JOIN users u ON l.user_id=u.id ORDER BY l.start_date DESC");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Leaves</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container" style="max-width:1000px; margin:4vh auto;">
  <div class="brand">
    <a href="<?php echo $role=='Admin'?'dashboard-admin.php':'dashboard-employee.php'; ?>" class="brand-link" aria-label="WorkLoom">
      <img src="assets/logo.svg" alt="WorkLoom logo" class="brand-icon" />
      <span class="brand-name">WorkLoom</span>
    </a>
  </div>

  <header class="page-header">
    <h1>Leave Requests</h1>
  </header>

<?php if($role=='Employee'){ ?>
  <section class="card">
    <form action="backend/leave_process.php" method="POST" class="auth-form">
      <label class="sr-only" for="leave_type">Leave type</label>
      <select name="leave_type" id="leave_type" required>
        <option value="Paid">Paid</option>
        <option value="Sick">Sick</option>
        <option value="Unpaid">Unpaid</option>
      </select>

      <div style="display:flex; gap:12px; margin-top:8px;">
        <label><span>Start</span><input type="date" name="start_date" required></label>
        <label><span>End</span><input type="date" name="end_date" required></label>
      </div>

      <label style="margin-top:8px;"><span>Remarks</span><input type="text" name="remarks"></label>
      <div class="panel-actions"><button type="submit" name="apply_leave" class="primary-btn">Apply Leave</button></div>
    </form>
  </section>
<?php } ?>

  <section class="card">
    <div class="table-wrap">
      <table class="striped">
        <thead>
          <tr>
            <?php if($role=='Admin'){ echo "<th>Name</th>"; } ?>
            <th>Type</th><th>Start</th><th>End</th><th>Status</th>
            <?php if($role=='Admin'){ echo "<th>Action</th>"; } ?>
          </tr>
        </thead>
        <tbody>
          <?php while($row=$leaves->fetch_assoc()){ ?>
          <tr>
            <?php if($role=='Admin'){ echo "<td>".htmlspecialchars($row['name'])."</td>"; } ?>
            <td><?php echo htmlspecialchars($row['leave_type']); ?></td>
            <td><?php echo htmlspecialchars($row['start_date']); ?></td>
            <td><?php echo htmlspecialchars($row['end_date']); ?></td>
            <td><?php echo htmlspecialchars($row['status']); ?></td>
            <?php if($role=='Admin'){ ?>
            <td>
              <form action="backend/leave_process.php" method="POST" style="display:flex; gap:8px; align-items:center;">
                <input type="hidden" name="leave_id" value="<?php echo $row['id']; ?>">
                <select name="status">
                  <option value="Approved">Approve</option>
                  <option value="Rejected">Reject</option>
                </select>
                <button type="submit" name="update_leave" class="primary-btn">Update</button>
              </form>
            </td>
            <?php } ?>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </section>

  <a href="<?php echo $role=='Admin'?'dashboard-admin.php':'dashboard-employee.php'; ?>" class="btn-logout" style="display:inline-block; margin-top:14px;">Back</a>
</div>
</body>
</html>
