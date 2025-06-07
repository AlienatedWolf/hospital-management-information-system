<?php
session_start();
if (isset($_SESSION["user"])) {
    if (($_SESSION["user"]) == "" || $_SESSION['usertype'] != 'd') {
        header("location: ../login.php");
    }
} else {
    header("location: ../login.php");
}

if ($_POST) {
    include("../connection.php");

    $appoid = $_POST["appoid"];
    $predesc = $_POST["predesc"];

    $useremail = $_SESSION["user"];
    $docrow = $database->query("SELECT docid FROM doctor WHERE docemail='$useremail'");
    $docfetch = $docrow->fetch_assoc();
    $docid = $docfetch["docid"];

    $sql = "INSERT INTO prescription (appoid, docid, predesc) VALUES ('$appoid', '$docid', ?)";
    $stmt = $database->prepare($sql);
    $stmt->bind_param("s", $predesc);
    $stmt->execute();
    $preid = $stmt->insert_id;

    $updateSql = "UPDATE appointment SET status='finished' WHERE appoid='$appoid'";
    $database->query($updateSql);

    header("location: medicine-request.php?action=add&preid=$preid&appoid=$appoid&docid=$docid");

}
?>
