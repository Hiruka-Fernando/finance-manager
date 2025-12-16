<?php include "config/db.php"; ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manager</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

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

/* NAVBAR — SAME AS INDEX */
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

/* FORM CARD */
.card{
    background:#fff;
    width:500px;
    padding:35px;
    margin:150px auto;
    border-radius:15px;
    box-shadow:0 6px 20px rgba(0,0,0,0.18);
}
label{
    font-weight:bold;
    margin-bottom:5px;
}
input, select{
    width:100%;
    padding:10px;
    border:1px solid #bbb;
    border-radius:8px;
    margin-bottom:15px;
}
input:focus, select:focus{
    border-color:#00bfff;
    outline:none;
    box-shadow:0 0 5px rgba(0,191,255,.5);
}
.inline-options{
    display:flex;
    gap:20px;
    margin-bottom:15px;
}
.inline-options input{
    width:auto;
}
.hidden{ display:none; }

button{
    background:#00ffa5;
    border:none;
    border-radius:8px;
    padding:12px;
    font-size:17px;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}
button:hover{
    background:#16f5c8;
    transform:scale(1.05);
}

/* MOBILE */
@media (max-width:600px){
    nav ul{ display:none; }
    .card{ width:90%; }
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
        <li><a href="index.php">Home</a></li>
        <li><a href="d_report.php">Daily</a></li>
        <li><a href="w_report.php">Weekly</a></li>
        <li><a href="m_report.php">Monthly</a></li>
    </ul>
</nav>

<!-- FORM -->
<div class="card">
<form method="POST">

<label>Date</label>
<input type="date" name="date" required>

<label>Income Statement</label>
<div class="inline-options">
    <label><input type="radio" name="type" value="income"> Income</label>
    <label><input type="radio" name="type" value="expense"> Expense</label>
</div>

<div id="incomeBox" class="hidden">
<label>Income Type</label>
<select name="income_category">
    <option>Monthly Income</option>
    <option>Job/Business</option>
    <option>Investment</option>
    <option>Other</option>
</select>
</div>

<div id="expenseBox" class="hidden">
<label>Category</label>
<select name="expense_category">
    <option>Rent</option> 
    <option>Food/snacks</option> 
    <option>Transport</option> 
    <option>Health</option> 
    <option>Education</option> 
    <option>Personal Care</option> 
    <option>Stationary</option> 
    <option>Digital & Tech</option> 
    <option>Clothing</option> 
    <option>Social & Lifestyle</option> 
    <option>Shopping</option> 
    <option>Other</option>
</select>
</div>

<label>Description</label>
<input type="text" name="description">

<label>Amount</label>
<input type="number" name="amount" required>

<button type="submit">Submit</button>
</form>
</div>

<script>
const income = document.querySelector("input[value='income']");
const expense = document.querySelector("input[value='expense']");
const incomeBox = document.getElementById("incomeBox");
const expenseBox = document.getElementById("expenseBox");

income.onclick = () => {
    incomeBox.classList.remove("hidden");
    expenseBox.classList.add("hidden");
};
expense.onclick = () => {
    expenseBox.classList.remove("hidden");
    incomeBox.classList.add("hidden");
};
</script>

<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $category = ($_POST['type'] === 'income')
        ? $_POST['income_category']
        : $_POST['expense_category'];

    $stmt = $conn->prepare(
        "INSERT INTO transactions (trans_date, type, category, description, amount)
         VALUES (?,?,?,?,?)"
    );

    $stmt->bind_param(
        "ssssd",
        $_POST['date'],
        $_POST['type'],
        $category,
        $_POST['description'],
        $_POST['amount']
    );

    $stmt->execute();
}
?>


</body>
</html>
