<?php
session_start();
if (isset($_SESSION["user"])) {
    if (($_SESSION["user"]) == "" or $_SESSION['usertype'] != 'ph') {
        header("location: ../login.php");
    }
} else {
    header("location: ../login.php");
}
include("../connection.php");

if ($_POST) {
    $mname = $_POST['mname'];
    $stock = $_POST['stock'];
    $categoryid = $_POST['categoryid'];
    $price = $_POST['price'];

    $result = $database->query("SELECT * FROM medicine WHERE mname='$mname';");

    if ($result->num_rows > 0) {
        $error = '1';
    } else {
        $sql = "INSERT INTO medicine (mname, stock, price, categoryid) VALUES ('$mname', '$stock', '$price', '$categoryid');";
        $database->query($sql);
        $error = '4'; 
    }
} else {
    $error = '3';
}

header("location: medicine.php?action=add&error=" . $error);
?>
