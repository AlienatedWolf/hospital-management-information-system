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
    $id = $_POST['id00'];
    $mname = $_POST['mname'];
    $categoryid = $_POST['categoryid'];
    $stock = $_POST['stock'];
    $price = $_POST['price'];

    $result = $database->query("SELECT * FROM medicine WHERE medicineid='$id'");
    $medicine = $result->fetch_assoc();

    $categoryResult = $database->query("SELECT * FROM medicine_category WHERE categoryid='$categoryid'");
    $category = $categoryResult->fetch_assoc();

    if ($medicine && $category) {
        $sql1 = "UPDATE medicine SET mname='$mname', categoryid='$categoryid', stock='$stock', price='$price' WHERE medicineid='$id'";
        if ($database->query($sql1) === TRUE) {
            $error = '4'; 
        } else {
            $error = '1'; 
        }
    } else {
        $error = '2';
    }
} else {
    $error = '3';
}

header("location: medicine.php?action=edit&error=" . $error . "&id=" . $id);
?>
