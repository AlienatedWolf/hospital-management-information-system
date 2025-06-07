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
    $result001 = $database->query("select * from doctor where docid=$id;");
    $email = ($result001->fetch_assoc())["docemail"];
    $sql = $database->query("delete from webuser where email='$email';");
    $sql = $database->query("delete from doctor where docemail='$email';");
    $sql = $database->query("DELETE FROM schedule WHERE docid=$id;");

    $result = $database->query("SELECT MAX(docid) AS max_id FROM doctor");
    $row = $result->fetch_assoc();
    $next_id = $row['max_id'] + 1;
    $database->query("ALTER TABLE doctor AUTO_INCREMENT = $next_id;");
    header("location: ../logout.php");
}
?>
