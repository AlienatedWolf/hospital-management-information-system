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
    $id = $_GET["id"];
    $sql = $database->query("delete from schedule where scheduleid='$id';");

    $result = $database->query("SELECT MAX(scheduleid) AS max_id FROM schedule");
    $row = $result->fetch_assoc();
    $next_id = $row['max_id'] + 1;
    $database->query("ALTER TABLE schedule AUTO_INCREMENT = $next_id;");
    header("location: schedule.php");
}
?>
