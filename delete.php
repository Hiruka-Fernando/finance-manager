<?php
include "config/db.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid request");
}

$id = (int)$_GET['id'];

/* Get date for redirect */
$get = $conn->prepare("SELECT trans_date FROM transactions WHERE id=?");
$get->bind_param("i", $id);
$get->execute();
$res = $get->get_result();

if ($res->num_rows === 0) {
    die("Record not found");
}

$date = $res->fetch_assoc()['trans_date'];

/* Delete */
$del = $conn->prepare("DELETE FROM transactions WHERE id=?");
$del->bind_param("i", $id);
$del->execute();

header("Location: day_view.php?date=$date");
exit;
