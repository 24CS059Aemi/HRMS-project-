<?php
session_start();
include 'backend/db.php';
$user_id=$_SESSION['user_id'];
$role=$_SESSION['role'];
if(!isset($user_id)) header("Location: login.php");

// Get attendance
if($role=='Employee'){
    $attendance=$conn->query("SELECT * FROM attendance WHERE user_id='$user_id' ORDER BY date DESC");
}else{
    $attendance=$conn->query("SELECT a.*, u.name FROM attendance a JOIN users u ON a.user_id=u.id ORDER BY a.date DESC");
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Attendance - WorkLoom</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php $dashboard = ($role=='Admin') ? 'dashboard-admin.php' : 'dashboard-employee.php'; ?>
<div class="container" style="max-width:900px; margin:4vh auto;">
  <div class="brand">
    <a href="<?php echo $dashboard; ?>" class="brand-link" aria-label="WorkLoom">
      <img src="assets/logo.svg" alt="WorkLoom logo" class="brand-icon" />
      <span class="brand-name">WorkLoom</span>
    </a>
  </div>

  <header class="page-header">
    <h1>Attendance</h1>
  </header>

<div class="attendance-card card">
  <div class="attendance-header">
    <div class="attendance-tabs">
      <div class="attendance-title">Attendance</div>
      <div class="attendance-controls">
        <label class="sr-only" for="monthSelect">Month</label>
        <select id="monthSelect" aria-label="Select month">
          <?php for($m=1;$m<=12;$m++){ $label=date('F',mktime(0,0,0,$m,1)); $sel = ($m==date('n'))? 'selected' : ''; echo "<option value=\"$m\" $sel>$label</option>"; } ?>
        </select>
        <span class="month-pill dark" id="monthPill"><?php echo date('F'); ?></span>
      </div>
    </div>
    <div class="attendance-summary">
      <div class="summary-item"><strong><?php
        // count present in loaded rows (basic)
        $countPresent=0; $countLeave=0; $total=0;
        $attendance->data_seek(0);
        while($r=$attendance->fetch_assoc()){
            $total++;
            if(strtolower($r['status'])=='present') $countPresent++;
            if(strtolower($r['status'])=='leave') $countLeave++;
        }
        echo $countPresent;
      ?></strong><span>Days Present</span></div>
      <div class="summary-item"><strong><?php echo $countLeave; ?></strong><span>Leaves</span></div>
      <div class="summary-item"><strong><?php echo $total; ?></strong><span>Total days</span></div>
    </div>
  </div>

  <div class="table-wrap">
    <table class="striped attendance-table">
      <thead>
        <tr>
          <?php if($role=='Admin'){ echo "<th>Name</th>"; } ?>
          <th>Date</th>
          <th>Status</th>
          
        </tr>
      </thead>
      <tbody>
        <?php $attendance->data_seek(0); while($row=$attendance->fetch_assoc()){ $d = $row['date']; $m = date('n', strtotime($d)); ?>
        <tr data-month="<?php echo $m; ?>">
          <?php if($role=='Admin'){ echo "<td>".htmlspecialchars($row['name'])."</td>"; } ?>
          <td><?php echo htmlspecialchars($d); ?></td>
          <td class="status-cell"><?php echo htmlspecialchars($row['status']); ?></td>
          <td>
            <?php if($role=='Admin' || $row['user_id']==$user_id){ ?>
            <button class="btn-link edit-row" data-id="<?php echo $row['id']; ?>">Edit</button>
            <form class="inline-edit" action="backend/attendance_process.php" method="POST" style="display:none;">
              <input type="hidden" name="attendance_id" value="<?php echo $row['id']; ?>">
              <select name="status">
                <option value="Present">Present</option>
                <option value="Absent">Absent</option>
                <option value="Half-day">Half-day</option>
                <option value="Leave">Leave</option>
              </select>
              <button type="submit" name="update_attendance" class="primary-btn small">Save</button>
            </form>
            <?php } else { echo '&mdash;'; } ?>
          </td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>

<a href="<?php echo $role=='Admin'?'dashboard-admin.php':'dashboard-employee.php'; ?>" class="btn-logout" style="display:inline-block; margin-top:14px;">Back</a>
</div> <!-- .container -->

<script>
document.addEventListener('DOMContentLoaded', function(){
  const monthSelect = document.getElementById('monthSelect');
  const monthPill = document.getElementById('monthPill');
  const rows = document.querySelectorAll('.attendance-table tbody tr');

  function applyFilter(){
    const val = monthSelect.value;
    monthPill.textContent = monthSelect.options[monthSelect.selectedIndex].text;
    rows.forEach(r => {
      if(r.dataset.month === val) r.style.display = '';
      else r.style.display = 'none';
    });
  }

  monthSelect.addEventListener('change', applyFilter);
  applyFilter(); // initial

  // toggle inline edit forms
  document.querySelectorAll('.edit-row').forEach(btn=>{
    btn.addEventListener('click', function(e){
      const tr = btn.closest('tr');
      const form = tr.querySelector('.inline-edit');
      if(!form) return;
      form.style.display = (getComputedStyle(form).display === 'none') ? 'inline-block' : 'none';
    });
  });
});
</script>

</body>
</html>
