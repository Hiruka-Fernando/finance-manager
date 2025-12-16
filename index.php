<?php
include "config/db.php";

$today = date("Y-m-d");

/* TOTAL INCOME & EXPENSE */
$income = $conn->query("
    SELECT SUM(amount) total 
    FROM transactions 
    WHERE type='income'
")->fetch_assoc()['total'] ?? 0;

$expense = $conn->query("
    SELECT SUM(amount) total 
    FROM transactions 
    WHERE type='expense'
")->fetch_assoc()['total'] ?? 0;

/* TODAY INCOME */
$todayIncome = $conn->query("
    SELECT SUM(amount) total 
    FROM transactions 
    WHERE type='income' AND trans_date='$today'
")->fetch_assoc()['total'] ?? 0;

/* TODAY EXPENSE */
$todayExpense = $conn->query("
    SELECT SUM(amount) total 
    FROM transactions 
    WHERE type='expense' AND trans_date='$today'
")->fetch_assoc()['total'] ?? 0;

$balance = $income - $expense;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Finance Manager</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial,sans-serif;
}
body{
    background:#e9ecef;
}

/* NAVBAR (EXACT STYLE PRESERVED) */
nav{
    background:linear-gradient(90deg,#000,#222);
    color:#fff;
    width:100%;
    padding:14px 30px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    position:fixed;
    top:0;
    left:0;
    z-index:1000;
    box-shadow:0 3px 10px rgba(0,0,0,0.4);
}
nav .logo a{
    text-decoration:none;
    color:aliceblue;
    font-size:26px;
    font-weight:bold;
    letter-spacing:1px;
    text-transform:uppercase;
}
nav ul{
    list-style:none;
    display:flex;
    gap:28px;
}
nav ul li a{
    text-decoration:none;
    color:#fff;
    font-size:16px;
    padding:6px 10px;
    border-radius:4px;
    transition:0.3s ease;
}
nav ul li a:hover,
nav ul li a.active{
    color:#00bfff;
}

/* TODAY CARD */
.today{
    background:#fff;
    width:450px;
    padding:35px;
    margin:150px auto;
    border-radius:15px;
    box-shadow:0 6px 20px rgba(0,0,0,0.18);
    display:flex;
    flex-direction:column;
    gap:20px;
}
.today h2{
    font-size:34px;
    color:#222;
    text-align:center;
}
.today ul{
    list-style:none;
    font-size:18px;
    color:#333;
    line-height:1.8;
}
.today ul li strong{
    color:#000;
}
.today button a{
    text-decoration:none;
    color:#000;
    font-size:17px;
    font-weight:bold;
}
.today button{
    margin-top:10px;
    align-self:center;
    background:#00ffa5;
    border:none;
    border-radius:8px;
    padding:10px 24px;
    transition:0.3s ease;
}
.today button:hover{
    cursor:pointer;
    background:#16f5c8;
    transform:scale(1.05);
}

/* MOBILE */
@media (max-width:600px){
    nav ul{ display:none; }
    .today{ width:90%; }
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav>
    <div class="logo">
        <a href="dashboard.php">Dashboard</a>
    </div>
    <ul>
        <li><a href="index.php" class="active">Home</a></li>
        <li><a href="d_report.php">Daily</a></li>
        <li><a href="w_report.php">Weekly</a></li>
        <li><a href="m_report.php">Monthly</a></li>
    </ul>
</nav>

<!-- TODAY CARD -->
<div class="today">
    <h2>Today</h2>
    <ul>
        <li><strong>Date:</strong> <?=date("d/m/Y")?></li>
        <li><strong>Income:</strong> Rs. <?=number_format($todayIncome)?></li>
        <li><strong>Expenses:</strong> Rs. <?=number_format($todayExpense)?></li>
        <li><strong>Balance:</strong> Rs. <?=number_format($balance)?></li>
    </ul>
    <button><a href="manager.php">Manage</a></button>
</div>

</body>
</html>
