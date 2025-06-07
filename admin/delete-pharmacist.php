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
    $result001 = $database->query("select * from pharmacist where parid=$id;");
    $email = ($result001->fetch_assoc())["paremail"];
    $sql = $database->query("delete from webuser where email='$email';");
    $sql = $database->query("delete from pharmacist where paremail='$email';");

    $result = $database->query("SELECT MAX(parid) AS max_id FROM pharmacist");
    $row = $result->fetch_assoc();
    $next_id = $row['max_id'] + 1;
    $database->query("ALTER TABLE pharmacist AUTO_INCREMENT = $next_id;");
    header("location: pharmacist.php");
}
?>
