<?php
session_start();
if (isset($_SESSION["user"])) {
    if ($_SESSION["user"] == "" || $_SESSION['usertype'] != 'ph') {
        header("location: ../login.php");
        exit();
    }
} else {
    header("location: ../login.php");
    exit();
}

include("../connection.php");

if ($_POST && isset($_POST['preid'], $_POST['parid'])) {
    $preid = $_POST['preid'];
    $parid = $_POST['parid'];

    $query = $database->prepare("SELECT medicineid, amount FROM medicine_request WHERE preid = ?");
    $query->bind_param("i", $preid);
    $query->execute();
    $result = $query->get_result();

    if ($result->num_rows > 0) {
        $allApproved = true;

        while ($row = $result->fetch_assoc()) {
            $medicineid = $row['medicineid'];
            $amount = $row['amount'];

            $stockStmt = $database->prepare("SELECT stock FROM medicine WHERE medicineid = ?");
            $stockStmt->bind_param("i", $medicineid);
            $stockStmt->execute();
            $stockResult = $stockStmt->get_result();

            if ($stockResult->num_rows > 0) {
                $stockRow = $stockResult->fetch_assoc();
                $currentStock = $stockRow['stock'];

                if ($currentStock >= $amount) {
                    $newStock = $currentStock - $amount;

                    $updateStock = $database->prepare("UPDATE medicine SET stock = ? WHERE medicineid = ?");
                    $updateStock->bind_param("ii", $newStock, $medicineid);
                    $updateStock->execute();
                } else {
                    $allApproved = false;
                    break;
                }
            } else {
                $allApproved = false; 
                break;
            }
        }

        if ($allApproved) {
            $updateRequest = $database->prepare("UPDATE medicine_request SET parid = ?, status = 'approved' WHERE preid = ?");
            $updateRequest->bind_param("ii", $parid, $preid);
            $updateRequest->execute();
        } else {
            $error = '5'; 
        }

    } else {
        $error = '1'; 
    }
} else {
    $error = '3'; 
}

header("location: prescription.php?action=approve&error=" . $error);
exit();
?>
