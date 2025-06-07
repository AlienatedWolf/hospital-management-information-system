<?php
session_start();

if (isset($_SESSION["user"])) {
    if ($_SESSION["user"] == "" || $_SESSION['usertype'] != 'p') {
        header("location: ../login.php");
        exit();
    }
} else {
    header("location: ../login.php");
    exit();
}

include("../connection.php");

$id = $_GET["id"];

$sql = "DELETE FROM appointment WHERE appoid = ?";
$stmt = $database->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $database->query("SELECT MAX(appoid) AS max_id FROM appointment;");
$row = $result->fetch_assoc();
$next_id = $row['max_id'] + 1;
$database->query("ALTER TABLE appointment AUTO_INCREMENT = $next_id;");

header("location: appointment.php");
exit();
?>
