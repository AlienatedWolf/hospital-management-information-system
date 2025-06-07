<?php
session_start();
if (isset($_SESSION["user"])) {
    if ($_SESSION["user"] == "" || $_SESSION['usertype'] != 'd') {
        header("location: ../login.php");
    }
} else {
    header("location: ../login.php");
}

if ($_POST) {
    include("../connection.php");

    $preid = $_POST["preid"];
    $medicineids = $_POST['medicineid'];
    $amount = $_POST['amount'];
    $reqdesc = $_POST['reqdesc'];

    foreach ($medicineids as $index => $medicineid) {
        $checkSql = "SELECT COUNT(*) FROM medicine WHERE medicineid = ?";
        $stmtCheck = $database->prepare($checkSql);
        $stmtCheck->bind_param("i", $medicineid);
        $stmtCheck->execute();
        $stmtCheck->bind_result($count);
        $stmtCheck->fetch();

        if ($count > 0) {
            $stmtCheck->close(); 
            $sql = "INSERT INTO medicine_request (preid, medicineid, amount, reqdesc, status) 
                    VALUES (?, ?, ?, ?, 'pending')";
            $stmt = $database->prepare($sql);
            $stmt->bind_param("iiis", $preid, $medicineid, $amount[$index], $reqdesc[$index]);
            $stmt->execute();
            $stmt->close();
        } else {
            echo "Error: Medicine ID $medicineid does not exist.";
            exit();
        }
    }

    if (isset($_POST['submit'])) {
        header("location: medicine-request.php?preid=$preid&action=request-added");
        exit();
    } else {
        header("location: medicine-request.php?preid=$preid");
        exit();
    }
}
?>
