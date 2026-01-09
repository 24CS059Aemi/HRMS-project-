<?php
session_start();
include 'db.php';

// Signup
if(isset($_POST['signup'])){
    $employee_id = $_POST['employee_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $role = $_POST['role'];

    $sql = "INSERT INTO users (employee_id,name,email,password,role) VALUES ('$employee_id','$name','$email','$password','$role')";
    if($conn->query($sql)){
        header("Location: ../login.php");
    }else{
        echo "Error: ".$conn->error;
    }
}

// Login
if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);
    if($result->num_rows == 1){
        $user = $result->fetch_assoc();
        if(password_verify($password,$user['password'])){
            $_SESSION['user_id']=$user['id'];
            $_SESSION['role']=$user['role'];
            if($user['role']=='Admin'){
                header("Location: ../dashboard-admin.php");
            }else{
                header("Location: ../dashboard-employee.php");
            }
        }else{
            echo "Invalid Password!";
        }
    }else{
        echo "No user found!";
    }
}

// Logout
if(isset($_GET['logout'])){
    session_destroy();
    header("Location: ../login.php");
}
?>
