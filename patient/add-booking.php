<?php
session_start();
if (isset($_SESSION["user"])) {
    if (($_SESSION["user"]) == "" or $_SESSION['usertype'] != 'p') {
        header("location: ../login.php");
    } else {
        $useremail = $_SESSION["user"];
    }
} else {
    header("location: ../login.php");
}
include("../connection.php");
$sqlmain = "select * from patient where pemail=?";
$stmt = $database->prepare($sqlmain);
$stmt->bind_param("s", $useremail);
$stmt->execute();
$userrow = $stmt->get_result();
$userfetch = $userrow->fetch_assoc();
$userid = $userfetch["pid"];
$username = $userfetch["pname"];
if ($_POST) {
    if (isset($_POST["booknow"])) {
        $apponum = $_POST["apponum"];
        $scheduleid = $_POST["scheduleid"];
        $date = $_POST["date"];
        $scheduleid = $_POST["scheduleid"];
        $sql2 = "INSERT INTO appointment(pid, apponum, scheduleid, status, appodate) 
         VALUES ($userid, $apponum, $scheduleid, 'pending', '$date')";
        $result = $database->query($sql2);

        if ($result) {
            $appoid = $database->insert_id;

            $sql3 = "INSERT INTO appointment_history(appoid) VALUES ($appoid)";
            $result2 = $database->query($sql3);
        }


        header("location: appointment.php?action=booking-added&id=" . $apponum . "&titleget=none");
    }
}
?>
