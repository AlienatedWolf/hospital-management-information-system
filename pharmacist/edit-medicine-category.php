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
    $categoryid = $_POST['id00'];
    $cname = $_POST['cname'];
    $cdesc = $_POST['cdesc'];

    $categoryResult = $database->query("SELECT * FROM medicine_category WHERE categoryid='$categoryid'");
    $category = $categoryResult->fetch_assoc();

    if ($category) {
        $sql = "UPDATE medicine_category SET cname='$cname', cdesc='$cdesc' WHERE categoryid='$categoryid'";
        if ($database->query($sql) === TRUE) {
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

header("location: medicine-category.php?action=edit&error=" . $error . "&id=" . $categoryid);
?>
