<?php
include "config/db.php";
$date = $_GET['date'] ?? date("Y-m-d");

/* Income */
$income = $conn->query("
SELECT category,SUM(amount) total
FROM transactions
WHERE type='income' AND trans_date='$date'
GROUP BY category
");

$iL=[];$iD=[];
while($r=$income->fetch_assoc()){
$iL[]=$r['category'];
$iD[]=$r['total'];
}

/* Expense */
$expense = $conn->query("
SELECT category,SUM(amount) total
FROM transactions
WHERE type='expense' AND trans_date='$date'
GROUP BY category
");

$eL=[];$eD=[];
while($r=$expense->fetch_assoc()){
$eL[]=$r['category'];
$eD[]=$r['total'];
}

$rows = $conn->query("SELECT * FROM transactions WHERE trans_date='$date'");
?>

<!DOCTYPE html>
<html>
<head>
<title><?=date("d M Y",strtotime($date))?></title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body{background:#e9ecef;font-family:Arial}
.wrapper{max-width:1100px;margin:40px auto}
.charts{display:grid;grid-template-columns:1fr 1fr;gap:25px}
.card{background:#fff;padding:20px;border-radius:15px}
table{width:100%;border-collapse:collapse}
th,td{border:1px solid #ddd;padding:8px}
th{background:#3b6edc;color:#fff}
.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.back-btn{
    background:#343a40;
    color:#fff;
    text-decoration:none;
    padding:10px 18px;
    border-radius:8px;
    font-size:14px;
    transition:.3s;
}

.back-btn:hover{
    background:#000;
}

</style>
</head>

<body>

<div class="wrapper">
<div class="top-bar">
    <a href="dashboard.php" class="back-btn">Back to Dashboard</a>
</div>

<h2 style="text-align:center">Date: <?=date("d/m/Y",strtotime($date))?></h2>

<div class="charts">
<div class="card"><canvas id="income"></canvas></div>
<div class="card"><canvas id="expense"></canvas></div>
</div>

<div class="card" style="margin-top:25px">
<table>
<tr>
<th>Type</th><th>Category</th><th>Amount</th><th>Description</th><th>Action</th>
</tr>
<?php while($r=$rows->fetch_assoc()): ?>
<tr>
<td><?=$r['type']?></td>
<td><?=$r['category']?></td>
<td><?=$r['amount']?></td>
<td><?=$r['description']?></td>
<td>
<a href="edit.php?id=<?=$r['id']?>">Edit</a>
<a href="delete.php?id=<?=$r['id']?>">Delete</a>
</td>
</tr>
<?php endwhile ?>
</table>
</div>

</div>

<script>
new Chart(income,{type:'pie',data:{labels:<?=json_encode($iL)?>,datasets:[{data:<?=json_encode($iD)?>}]}});
new Chart(expense,{type:'pie',data:{labels:<?=json_encode($eL)?>,datasets:[{data:<?=json_encode($eD)?>}]}});
</script>

</body>
</html>
