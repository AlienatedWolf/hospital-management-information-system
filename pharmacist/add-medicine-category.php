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
    $cname = $_POST['cname'];
    $cdesc = $_POST['cdesc'];

    $result = $database->query("SELECT * FROM medicine_category WHERE cname = '$cname'");
    if ($result->num_rows > 0) {
        $error = '1';
    } else {
        $sql = "INSERT INTO medicine_category (cname, cdesc) VALUES ('$cname', '$cdesc')";
        if ($database->query($sql)) {
            $error = '4';
        } else {
            $error = '3';
        }
    }
} else {
    $error = '3';
}

header("location: medicine-category.php?action=add&error=" . $error);
?>
