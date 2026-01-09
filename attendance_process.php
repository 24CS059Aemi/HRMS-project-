<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
}

// Mark Attendance
if(isset($_POST['mark_attendance'])){
    $user_id = $_SESSION['user_id'];
    $date = date('Y-m-d');
    $status = $conn->real_escape_string($_POST['status']);

    $check = $conn->query("SELECT * FROM attendance WHERE user_id='$user_id' AND date='$date'");
    if($check->num_rows==0){
        $conn->query("INSERT INTO attendance (user_id,date,status) VALUES ('$user_id','$date','$status')");
    }else{
        $conn->query("UPDATE attendance SET status='$status' WHERE user_id='$user_id' AND date='$date'");
    }
    header("Location: ../attendance.php");
}

// Update attendance (admin or owner)
if(isset($_POST['update_attendance'])){
    $att_id = intval($_POST['attendance_id']);
    $status = $conn->real_escape_string($_POST['status']);

    // verify privilege: allow if admin or owner
    $can = false;
    $row = $conn->query("SELECT * FROM attendance WHERE id='$att_id'")->fetch_assoc();
    if($row){
        if($_SESSION['role']=='Admin' || $row['user_id']==$_SESSION['user_id']) $can = true;
    }
    if($can){
        $conn->query("UPDATE attendance SET status='$status' WHERE id='$att_id'");
    }
    header("Location: ../attendance.php");
}
?>
