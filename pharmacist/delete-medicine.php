<?php
session_start();
if (isset($_SESSION["user"])) {
    if (($_SESSION["user"]) == "" or $_SESSION['usertype'] != 'ph') {
        header("location: ../login.php");
    }
} else {
    header("location: ../login.php");
}
if ($_GET) {
    include("../connection.php");
    $id = $_GET["id"];
    $result001 = $database->query("SELECT categoryid FROM medicine WHERE medicineid = $id;");
    if ($row = $result001->fetch_assoc()) {
        $categoryid = $row["categoryid"];
        $database->query("DELETE FROM medicine WHERE medicineid = $id;");
        $checkCategory = $database->query("SELECT * FROM medicine WHERE categoryid = $categoryid;");
        if ($checkCategory->num_rows == 0) {
            $database->query("DELETE FROM medicine_category WHERE categoryid = $categoryid;");
        }
        $result = $database->query("SELECT MAX(medicineid) AS max_id FROM medicine;");
        $row = $result->fetch_assoc();
        $next_id = $row['max_id'] + 1;
        $database->query("ALTER TABLE medicine AUTO_INCREMENT = $next_id;");
    }

    header("location: medicine.php");
    exit();
}
?>
