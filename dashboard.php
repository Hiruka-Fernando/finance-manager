<?php
include "config/db.php";

$selected = $_GET['month'] ?? date("Y-m-01");
$year  = date("Y", strtotime($selected));
$month = date("m", strtotime($selected));
$today = date("Y-m-d");

$prev = date("Y-m-01", strtotime("$selected -1 month"));
$next = date("Y-m-01", strtotime("$selected +1 month"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body{margin:0;font-family:Arial;background:#e9ecef}
nav{
background:linear-gradient(90deg,#000,#222);
color:#fff;padding:14px 30px;display:flex;justify-content:space-between
}
.wrapper{display:flex}
.sidebar{
width:200px;background:#777;color:#fff;padding:20px
}
.sidebar a{display:block;color:#fff;margin:15px 0;text-decoration:none}
.content{flex:1;padding:25px}

.header{
background:#ffeaa7;
padding:10px;
display:flex;
justify-content:center;
gap:25px;
font-weight:bold
}

.calendar{
display:grid;
grid-template-columns:repeat(7,1fr);
gap:15px;
margin-top:25px
}

.day{
background:#cdeac0;
border-radius:12px;
padding:30px 0;
text-align:center;
font-weight:bold;
cursor:pointer
}
.day.today{background:#7bed9f}
.day.disabled{opacity:.3;cursor:not-allowed}
</style>
</head>

<body>

<nav>
<strong>Dashboard</strong>
</nav>

<div class="wrapper">

<div class="sidebar">
<a href="index.php">Home</a>
<a href="d_report.php">Daily</a>
<a href="w_report.php">Weekly</a>
<a href="m_report.php">Monthly</a>
</div>

<div class="content">

<div class="header">
<a href="?month=<?=$prev?>">⬅</a>
<?=date("F Y", strtotime($selected))?>
<a href="?month=<?=$next?>">➡</a>
</div>

<div class="calendar">
<?php
$days = date("t", strtotime($selected));
for($d=1;$d<=$days;$d++){
    $date = "$year-$month-".str_pad($d,2,"0",STR_PAD_LEFT);
    if($date > $today) break;

    $cls = "day";
    if($date == $today) $cls .= " today";

    echo "<div class='$cls' onclick=\"location.href='day_view.php?date=$date'\">$d</div>";
}
?>
</div>

</div>
</div>

</body>
</html>
