<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<style>
body{
    margin:0;
    background:#0f172a;
    font-family:Arial;
    color:white;
}

/* NAVBAR */
.navbar{
    background:#020617;
    padding:15px 25px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    border-bottom:1px solid #1e293b;
}

.logo{
    display:flex;
    align-items:center;
    gap:10px;
}

.logo img{
    width:40px;
    height:40px;
}

.menu{
    display:flex;
    gap:15px;
}

.menu button{
    background:#1e293b;
    padding:8px 14px;
    border-radius:6px;
    border:none;
    color:white;
    cursor:pointer;
    transition:0.2s;
}

.menu button:hover{
    background:#334155;
}

/* Logout */
.logout-btn{
    background:#ef4444;
    padding:8px 14px;
    border-radius:6px;
    cursor:pointer;
    border:none;
}

.logout-btn:hover{
    background:#dc2626;
}

/* GRID */
.cards{
    display:grid;
    grid-template-columns:repeat(auto-fill, minmax(200px, 1fr));
    gap:20px;
    padding:20px;
}

.card{
    background:#1e293b;
    padding:20px;
    border-radius:12px;
    text-align:center;
    position:relative;
}

.card img{
    width:80px;
    height:80px;
    border-radius:50%;
    margin-bottom:10px;
}

/* Status Dots */
.dot{
    height:14px;
    width:14px;
    border-radius:50%;
    display:inline-block;
    position:absolute;
    top:12px;
    right:12px;
}

.green{ background:#22c55e; }  /* Present */
.yellow{ background:#eab308; } /* Absent */
.red{ background:#ef4444; }    /* On Leave */

.status{
    margin:6px 0;
    font-size:14px;
}

button{
    cursor:pointer;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">

    <!-- LEFT LOGO -->
    <div class="logo">
        <img src="assets/logo.svg">
        <h2>WorkLoom</h2>
    </div>

    <!-- CENTER MENU -->
    <div class="menu">
          <a href="attendance_salary.php"><button>Attendance and Salary</button></a>
          <a href="timeoff.html"><button>Time-off</button></a>
    </div>

    <!-- RIGHT LOGOUT -->
   <a href="login.php"><button class="logout-btn">Logout</button></a>

</div>

<!-- EMPLOYEE CARDS -->
<div class="cards">

    <!-- 1 -->
    <div class="card">
        <span class="dot green"></span>
        <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png">
        <h3>Employee 1</h3>
        <p class="status">Present</p>
        
    </div>

    <!-- 2 -->
    <div class="card">
        <span class="dot yellow"></span>
        <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png">
        <h3>Employee 2</h3>
        <p class="status">Absent</p>

    </div>

    <!-- 3 -->
    <div class="card">
        <span class="dot red"></span>
        <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png">
        <h3>Employee 3</h3>
        <p class="status">On Leave ✈️</p>
       
    </div>

    <!-- 4 -->
    <div class="card">
        <span class="dot green"></span>
        <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png">
        <h3>Employee 4</h3>
        <p class="status">Present</p>
       
    </div>

    <!-- 5 -->
    <div class="card">
        <span class="dot red"></span>
        <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png">
        <h3>Employee 5</h3>
        <p class="status">On Leave ✈️</p>
   
    </div>

    <!-- 6 -->
    <div class="card">
        <span class="dot green"></span>
        <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png">
        <h3>Employee 6</h3>
        <p class="status">Present</p>
       
    </div>

    <!-- 7 -->
    <div class="card">
        <span class="dot yellow"></span>
        <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png">
        <h3>Employee 7</h3>
        <p class="status">Absent</p>
       
    </div>

    <!-- 8 -->
    <div class="card">
        <span class="dot green"></span>
        <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png">
        <h3>Employee 8</h3>
        <p class="status">Present</p>
       
    </div>

    <!-- 9 -->
    <div class="card">
        <span class="dot red"></span>
        <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png">
        <h3>Employee 9</h3>
        <p class="status">On Leave ✈️</p>
        
    </div>

    <!-- 10 -->
    <div class="card">
        <span class="dot green"></span>
        <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png">
        <h3>Employee 10</h3>
        <p class="status">Present</p>
       
    </div>

</div>

<script>
function view(){
    alert("Employee Profile Opening...");
}
</script>

</body>
</html>
