<?php
include "config/db.php";

/* ---------- INCOME (WEEKLY) ---------- */
$incomeQuery = $conn->query("
    SELECT category, SUM(amount) total
    FROM transactions
    WHERE type='income'
    AND YEARWEEK(trans_date,1) = YEARWEEK(CURDATE(),1)
    GROUP BY category
");

$incomeLabels = [];
$incomeData   = [];

while ($row = $incomeQuery->fetch_assoc()) {
    $incomeLabels[] = $row['category'];
    $incomeData[]   = $row['total'];
}

/* ---------- EXPENSE (WEEKLY) ---------- */
$expenseQuery = $conn->query("
    SELECT category, SUM(amount) total
    FROM transactions
    WHERE type='expense'
    AND YEARWEEK(trans_date,1) = YEARWEEK(CURDATE(),1)
    GROUP BY category
");

$expenseLabels = [];
$expenseData   = [];

while ($row = $expenseQuery->fetch_assoc()) {
    $expenseLabels[] = $row['category'];
    $expenseData[]   = $row['total'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Weekly Report</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
@media(max-width:600px){
    nav ul{ display:none; }
}

.container{ max-width:1100px; margin:140px auto; }
.chart-box{
    background:#fff;
    border-radius:15px;
    box-shadow:0 6px 20px rgba(0,0,0,.18);
    padding:25px;
    margin-bottom:40px;
}
.chart-title{
    text-align:center;
    font-size:22px;
    margin-bottom:20px;
}
canvas{ max-height:400px; }
</style>
</head>

<body>
<nav>
    <div class="logo">
        <a href="dashboard.php">Dashboard</a>
    </div>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="d_report.php" >Daily</a></li>
        <li><a href="w_report.php" class="active">Weekly</a></li>
        <li><a href="m_report.php">Monthly</a></li>
    </ul>
</nav>

<div class="container">

    <div class="chart-box">
        <div class="chart-title">Weekly Income Distribution</div>
        <canvas id="incomePie"></canvas>
    </div>

    <div class="chart-box">
        <div class="chart-title">Weekly Expense Distribution</div>
        <canvas id="expensePie"></canvas>
    </div>

</div>

<script>
/* ---------- INCOME PIE ---------- */
const incomeLabels = <?=json_encode($incomeLabels)?>;
const incomeData   = <?=json_encode($incomeData)?>;

new Chart(document.getElementById('incomePie'), {
    type: 'pie',
    data: {
        labels: incomeLabels,
        datasets: [{
            data: incomeData,
            backgroundColor: [
                '#ff4d6d',
                '#ffa94d',
                '#ffd43b',
                '#4dabf7'
            ]
        }]
    },
    options: {
        onClick:(evt, elements)=>{
            if(elements.length){
                const index = elements[0].index;
                const category = incomeLabels[index];
                window.location.href =
                    `transactions.php?type=income&category=${encodeURIComponent(category)}&range=daily`;
            }
        },
        plugins: {
            tooltip: {
                callbacks: {
                    label: function(ctx) {
                        let total = ctx.dataset.data.reduce((a,b)=>a+b,0);
                        let value = ctx.raw;
                        let percent = ((value/total)*100).toFixed(1);
                        return `${ctx.label}: Rs. ${value} (${percent}%)`;
                    }
                }
            }
        }
    }
});


/* ---------- EXPENSE PIE ---------- */
const expenseLabels = <?=json_encode($expenseLabels)?>;
const expenseData   = <?=json_encode($expenseData)?>;

new Chart(document.getElementById('expensePie'), {
    type: 'pie',
    data: {
        labels: expenseLabels,
        datasets: [{
            data: expenseData,
            backgroundColor: [
                '#ff6b6b',
                '#ffa94d',
                '#ffd43b',
                '#69db7c',
                '#4dabf7',
                '#9775fa',
                '#ff8787',
                '#74c0fc',
                '#fab005',
                '#63e6be',
                '#ffa8a8',
                '#ced4da'
            ]
        }]
    },
    options: {
        onClick:(evt, elements)=>{
            if(elements.length){
                const index = elements[0].index;
                const category = expenseLabels[index];
                window.location.href =
                    `transactions.php?type=expense&category=${encodeURIComponent(category)}&range=weekly`;
            }
        },
        plugins: {
            tooltip: {
                callbacks: {
                    label: function(ctx) {
                        let total = ctx.dataset.data.reduce((a,b)=>a+b,0);
                        let value = ctx.raw;
                        let percent = ((value/total)*100).toFixed(1);
                        return `${ctx.label}: Rs. ${value} (${percent}%)`;
                    }
                }
            }
        }
    }
});
</script>

<script>
function getNextSundayMidnight() {
    const now = new Date();
    const nextSunday = new Date(now);

    const daysUntilSunday = (7 - now.getDay()) % 7;
    nextSunday.setDate(now.getDate() + daysUntilSunday);
    nextSunday.setHours(0, 0, 0, 0);

    if (nextSunday <= now) {
        nextSunday.setDate(nextSunday.getDate() + 7);
    }

    return nextSunday;
}

const now = new Date();
const nextSunday = getNextSundayMidnight();
const timeout = nextSunday - now;

setTimeout(() => {
    location.reload();
}, timeout);
</script>

</body>
</html>
