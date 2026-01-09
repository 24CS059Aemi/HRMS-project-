<?php
session_start();
include 'backend/db.php';

$user_id = $_SESSION['user_id'] ?? null;
$role = $_SESSION['role'] ?? null;

if (!$user_id) {
    header("Location: login.php");
    exit;
}

if ($role == 'Employee') {
    $query = $conn->query("SELECT * FROM payroll WHERE user_id='$user_id'");
    $payroll = $query ? $query->fetch_assoc() : null;
} else {
    $payroll = $conn->query("SELECT p.*, u.name FROM payroll p JOIN users u ON p.user_id = u.id");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Payroll</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container" style="max-width:1000px; margin:4vh auto;">
    
    <div class="brand">
        <a href="<?php echo ($role=='Admin') ? 'dashboard-admin.php' : 'dashboard-employee.php'; ?>" class="brand-link">
            <img src="assets/logo.svg" alt="WorkLoom logo" class="brand-icon" />
            <span class="brand-name">WorkLoom</span>
        </a>
    </div>

    <header class="page-header">
        <h1>Payroll</h1>
    </header>

    <!-- ADMIN CAN UPDATE PAYROLL -->
    <?php if ($role == 'Admin') { ?>
    <section class="card">
        <h3>Update Payroll</h3>
        <form action="backend/payroll_process.php" method="POST" style="display:grid; gap:10px;">
            <label><span>User ID</span><input type="text" name="user_id" required></label>
            <label><span>Basic Salary</span><input type="number" name="basic_salary" required></label>
            <label><span>Allowances</span><input type="number" name="allowances"></label>
            <label><span>Deductions</span><input type="number" name="deductions"></label>
            <div class="panel-actions">
                <button type="submit" name="update_payroll" class="primary-btn">Update</button>
            </div>
        </form>
    </section>
    <?php } ?>

    <!-- PAYROLL TABLE -->
    <section class="card">
        <div class="table-wrap">
            <table class="striped">
                <thead>
                    <tr>
                        <?php if ($role == 'Admin') { echo "<th>Name</th>"; } ?>
                        <th>Basic</th>
                        <th>Allowances</th>
                        <th>Deductions</th>
                        <th>Net Salary</th>
                    </tr>
                </thead>
                <tbody>

                <?php 
                // EMPLOYEE VIEW
                if ($role == 'Employee') {

                    if ($payroll) {
                        echo "<tr>
                                <td>".htmlspecialchars($payroll['basic_salary'])."</td>
                                <td>".htmlspecialchars($payroll['allowances'])."</td>
                                <td>".htmlspecialchars($payroll['deductions'])."</td>
                                <td>".htmlspecialchars($payroll['net_salary'])."</td>
                              </tr>";
                    } else {
                        echo "<tr><td colspan='4'>No payroll record found.</td></tr>";
                    }

                // ADMIN VIEW
                } else {

                    if ($payroll && $payroll->num_rows > 0) {
                        while ($row = $payroll->fetch_assoc()) {
                            echo "<tr>
                                    <td>".htmlspecialchars($row['name'])."</td>
                                    <td>".htmlspecialchars($row['basic_salary'])."</td>
                                    <td>".htmlspecialchars($row['allowances'])."</td>
                                    <td>".htmlspecialchars($row['deductions'])."</td>
                                    <td>".htmlspecialchars($row['net_salary'])."</td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>No payroll records available.</td></tr>";
                    }
                }
                ?>

                </tbody>
            </table>
        </div>
    </section>

    <a href="<?php echo ($role=='Admin') ? 'dashboard-admin.php' : 'dashboard-employee.php'; ?>" class="btn-logout" style="display:inline-block; margin-top:14px;">Back</a>

</div>
</body>
</html>
