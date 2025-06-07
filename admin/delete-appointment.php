<?php
session_start();
if (isset($_SESSION["user"])) {
    if (($_SESSION["user"]) == "" or $_SESSION['usertype'] != 'a') {
        header("location: ../login.php");
    }
} else {
    header("location: ../login.php");
}
if ($_GET) {
    include("../connection.php");
    $id = $_GET["id"];
    $sql = $database->query("delete from appointment where appoid='$id';");
    
    $result = $database->query("SELECT MAX(appoid) AS max_id FROM appointment");
    $row = $result->fetch_assoc();
    $next_id = $row['max_id'] + 1;
    $database->query("ALTER TABLE appointment AUTO_INCREMENT = $next_id;");
    header("location: appointment.php");
}
