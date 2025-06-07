<?php
session_start();
if (isset($_SESSION["user"])) {
    if ($_SESSION["user"] == "" || $_SESSION['usertype'] != 'p') {
        header("location: ../login.php");
        exit();
    } else {
        $useremail = $_SESSION["user"];
    }
} else {
    header("location: ../login.php");
    exit();
}

include("../connection.php");

$sqlmain = "SELECT * FROM patient WHERE pemail = ?";
$stmt = $database->prepare($sqlmain);
$stmt->bind_param("s", $useremail);
$stmt->execute();
$userrow = $stmt->get_result();
$userfetch = $userrow->fetch_assoc();
$userid = $userfetch["pid"];
$username = $userfetch["pname"];

if ($_GET) {
    $id = $_GET["id"];

    $sqlmain = "SELECT * FROM patient WHERE pid = ?";
    $stmt = $database->prepare($sqlmain);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result001 = $stmt->get_result();
    $email = ($result001->fetch_assoc())["pemail"];

    $sqlmain = "DELETE FROM webuser WHERE email = ?";
    $stmt = $database->prepare($sqlmain);
    $stmt->bind_param("s", $email);
    $stmt->execute();  

    $sqlmain = "DELETE FROM patient WHERE pemail = ?";
    $stmt = $database->prepare($sqlmain);
    $stmt->bind_param("s", $email);
    $stmt->execute();  

    $result = $database->query("SELECT MAX(pid) AS max_id FROM patient;");
    $row = $result->fetch_assoc();
    $next_id = $row['max_id'] + 1;
    $database->query("ALTER TABLE patient AUTO_INCREMENT = $next_id;");

    header("location: ../logout.php");
    exit();
}
?>
