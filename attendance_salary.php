<!DOCTYPE html>
<html>
<head>
<title>Attendance & Salary</title>

<style>
body{
    margin:0;
    font-family:Arial;
    background:#0f172a;
    color:white;
}

/* Navbar */
.navbar{
    background:#020617;
    padding:15px 20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    position:relative;
}

/* Logo */
.navbar .logo{
    height:40px;
}

/* Centered title */
.navbar h2{
    position:absolute;
    left:50%;
    transform:translateX(-50%);
    margin:0;
    font-size:20px;
}

/* Logout button */
button{
    background:#2563eb;
    color:white;
    border:none;
    padding:8px 14px;
    border-radius:5px;
    cursor:pointer;
}
button:hover{
    background:#1d4ed8;
}

/* Container */
.container{
    padding:20px;
}

/* Attendance & Salary Table */
.table-box, .salary-box{
    background:#020617;
    padding:20px;
    border-radius:10px;
    margin-bottom:30px;
}
h3{
    margin-bottom:15px;
}
table{
    width:100%;
    border-collapse:collapse;
}
th, td{
    padding:10px;
    text-align:center;
}
th{
    background:#020617;
    border-bottom:1px solid #334155;
}
td{
    border-bottom:1px solid #334155;
}
.status-present{
    color:#22c55e;
}
.status-absent{
    color:#eab308;
}
.status-leave{
    color:#ef4444;
}

/* Salary Section */
.salary-box td:last-child{
    font-weight:bold;
    color:#22c55e; /* Net Salary highlight */
}

</style>
</head>

<body>

<!-- Navbar -->
<div class="navbar">
    <!-- Logo -->
    <img src="assets/logo.svg" alt="Company Logo" class="logo">
    
    <!-- Title -->
    <h2>Attendance & Salary</h2>
    
    <!-- Logout Button -->
    <button onclick="location.href='login.php'">Logout</button>
</div>

<div class="container">

    <!-- Attendance Section -->
    <div class="table-box">
        <h3>Attendance List</h3>
        <table>
            <tr>
                <th>Date</th>
                <th>Employee</th>
                <th>Status</th>
            </tr>
            <tr>
                <td>01-10-2025</td>
                <td>Rahul</td>
                <td class="status-present">Present</td>
            </tr>
            <tr>
                <td>02-10-2025</td>
                <td>Jhon</td>
                <td class="status-absent">Absent</td>
            </tr>
            <tr>
                <td>03-10-2025</td>
                <td>Smit</td>
                <td class="status-leave">Leave</td>
            </tr>
            <tr>
                <td>04-10-2025</td>
                <td>Priya</td>
                <td class="status-present">Present</td>
            </tr>
            <tr>
                <td>05-10-2025</td>
                <td>Ankit</td>
                <td class="status-present">Present</td>
            </tr>
        </table>
    </div>

    <!-- Salary Section -->
    <div class="salary-box">
        <h3>Salary Information</h3>
        <table>
            <tr>
                <th>Employee</th>
                <th>Monthly Salary</th>
                <th>Yearly Salary</th>
                <th>Basic Pay</th>
                <th>HRA</th>
                <th>PF Deduction</th>
                <th>Net Salary</th>
            </tr>
            <tr>
                <td>Rahul</td>
                <td>₹50,000</td>
                <td>₹6,00,000</td>
                <td>₹30,000</td>
                <td>₹10,000</td>
                <td>₹2,000</td>
                <td>₹48,000</td>
            </tr>
            <tr>
                <td>Jhon</td>
                <td>₹40,000</td>
                <td>₹4,80,000</td>
                <td>₹25,000</td>
                <td>₹8,000</td>
                <td>₹1,500</td>
                <td>₹38,500</td>
            </tr>
            <tr>
                <td>Smit</td>
                <td>₹45,000</td>
                <td>₹5,40,000</td>
                <td>₹28,000</td>
                <td>₹9,000</td>
                <td>₹1,800</td>
                <td>₹43,200</td>
            </tr>
            <tr>
                <td>Priya</td>
                <td>₹55,000</td>
                <td>₹6,60,000</td>
                <td>₹32,000</td>
                <td>₹11,000</td>
                <td>₹2,200</td>
                <td>₹52,800</td>
            </tr>
            <tr>
                <td>Ankit</td>
                <td>₹48,000</td>
                <td>₹5,76,000</td>
                <td>₹29,000</td>
                <td>₹9,500</td>
                <td>₹1,900</td>
                <td>₹46,600</td>
            </tr>
        </table>
    </div>

</div>

</body>
</html>
