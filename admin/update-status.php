<?php
session_start();
if (isset($_SESSION["user"])) {
    if (($_SESSION["user"]) == "" or $_SESSION['usertype'] != 'a') {
        header("location: ../login.php");
    }
} else {
    header("location: ../login.php");
}
include("../connection.php");
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $appoid = $_POST["appoid"];
    $status = $_POST["status"];

    $stmt = $database->prepare("UPDATE appointment SET status = ? WHERE appoid = ?");
    $stmt->bind_param("si", $status, $appoid);
    if ($stmt->execute()) {
        header("Location: appointment.php");
    } else {
        echo "Error updating status.";
    }
}
?>
