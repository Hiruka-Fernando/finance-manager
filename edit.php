<?php
include "config/db.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid request");
}

$id = (int)$_GET['id'];

/* Fetch record */
$stmt = $conn->prepare("SELECT * FROM transactions WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Record not found");
}

$data = $result->fetch_assoc();

/* Update */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $category = ($_POST['type'] === 'income')
        ? $_POST['income_category']
        : $_POST['expense_category'];

    $update = $conn->prepare("
        UPDATE transactions
        SET trans_date=?, type=?, category=?, description=?, amount=?
        WHERE id=?
    ");

    $update->bind_param(
        "ssssdi",
        $_POST['date'],
        $_POST['type'],
        $category,
        $_POST['description'],
        $_POST['amount'],
        $id
    );

    $update->execute();

    header("Location: day_view.php?date=" . $_POST['date']);
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Edit Transaction</title>
<style>
body{background:#e9ecef;font-family:Arial}
.card{
    background:#fff;
    max-width:500px;
    margin:80px auto;
    padding:30px;
    border-radius:15px;
    box-shadow:0 6px 20px rgba(0,0,0,.2)
}
label{font-weight:bold}
input,select{
    width:100%;
    padding:10px;
    margin-bottom:15px;
    border-radius:8px;
    border:1px solid #bbb
}
.inline{display:flex;gap:20px;margin-bottom:15px}
button{
    background:#00bfff;
    color:#fff;
    border:none;
    padding:12px;
    width:100%;
    font-size:16px;
    border-radius:8px;
    cursor:pointer
}
.hidden{display:none}
</style>
</head>

<body>

<div class="card">
<h2>Edit Transaction</h2>

<form method="POST">

<label>Date</label>
<input type="date" name="date" value="<?=$data['trans_date']?>" required>

<label>Type</label>
<div class="inline">
<label>
<input type="radio" name="type" value="income" <?=$data['type']=='income'?'checked':''?>> Income
</label>
<label>
<input type="radio" name="type" value="expense" <?=$data['type']=='expense'?'checked':''?>> Expense
</label>
</div>

<div id="incomeBox" class="<?=$data['type']=='income'?'':'hidden'?>">
<label>Income Category</label>
<select name="income_category">
<?php
$incomeCats = ["Monthly Income","Job/Business","Investment","Other"];
foreach($incomeCats as $c){
    $sel = ($data['category']==$c)?"selected":"";
    echo "<option $sel>$c</option>";
}
?>
</select>
</div>

<div id="expenseBox" class="<?=$data['type']=='expense'?'':'hidden'?>">
<label>Expense Category</label>
<select name="expense_category">
<?php
$expenseCats = [
"Rent","Food/snacks","Transport","Health","Education",
"Personal Care","Stationary","Digital & Tech","Clothing",
"Social & Lifestyle","Shopping","Other"
];
foreach($expenseCats as $c){
    $sel = ($data['category']==$c)?"selected":"";
    echo "<option $sel>$c</option>";
}
?>
</select>
</div>

<label>Description</label>
<input type="text" name="description" value="<?=$data['description']?>">

<label>Amount</label>
<input type="number" name="amount" value="<?=$data['amount']?>" required>

<button type="submit">Update</button>

</form>
</div>

<script>
const income = document.querySelector("input[value='income']");
const expense = document.querySelector("input[value='expense']");
const incomeBox = document.getElementById("incomeBox");
const expenseBox = document.getElementById("expenseBox");

income.onclick = ()=>{incomeBox.classList.remove("hidden");expenseBox.classList.add("hidden");};
expense.onclick = ()=>{expenseBox.classList.remove("hidden");incomeBox.classList.add("hidden");};
</script>

</body>
</html>
