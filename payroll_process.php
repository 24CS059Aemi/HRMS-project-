<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role']!='Admin'){
    header("Location: ../login.php");
}

// Update Payroll
if(isset($_POST['update_payroll'])){
    $user_id = $_POST['user_id'];
    $basic = $_POST['basic_salary'];
    $allow = $_POST['allowances'];
    $deduct = $_POST['deductions'];

    $check = $conn->query("SELECT * FROM payroll WHERE user_id='$user_id'");
    if($check->num_rows==0){
        $conn->query("INSERT INTO payroll (user_id,basic_salary,allowances,deductions) VALUES ('$user_id','$basic','$allow','$deduct')");
    }else{
        $conn->query("UPDATE payroll SET basic_salary='$basic', allowances='$allow', deductions='$deduct' WHERE user_id='$user_id'");
    }
    header("Location: ../payroll.php");
}
?>
