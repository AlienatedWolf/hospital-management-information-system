<?php
session_start();
if (isset($_SESSION["user"])) {
    if (($_SESSION["user"]) == "" or $_SESSION['usertype'] != 'd') {
        header("location: ../login.php");
    }
} else {
    header("location: ../login.php");
}
if ($_GET) {
    include("../connection.php");
    $appoid = $_GET["id"];
    $status = $_GET["status"];
    $sql = $database->query("UPDATE appointment SET status='finished' WHERE appoid='$appoid'");
    
    header("Location: appointment.php");
}
?>
