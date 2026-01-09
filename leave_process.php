<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
}

// Apply Leave
if(isset($_POST['apply_leave'])){
    $user_id = $_SESSION['user_id'];
    $leave_type = $_POST['leave_type'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $remarks = $_POST['remarks'];

    $conn->query("INSERT INTO leaves (user_id,leave_type,start_date,end_date,remarks) VALUES ('$user_id','$leave_type','$start_date','$end_date','$remarks')");
    header("Location: ../leave.php");
}

// Approve/Reject Leave
if(isset($_POST['update_leave'])){
    $leave_id = $_POST['leave_id'];
    $status = $_POST['status'];

    $conn->query("UPDATE leaves SET status='$status' WHERE id='$leave_id'");
    header("Location: ../leave.php");
}
?>
