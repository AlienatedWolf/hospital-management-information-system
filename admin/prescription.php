<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="../css/admin.css">
    <title>Prescription</title>
</head>

<body>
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
    ?>
    <div class="container">
        <div class="menu">
            <div class="menu-container">
                <div class="profile-container">
                    <div>
                        <img src="../img/user.png" alt="" class="profile-img">
                    </div>
                    <div>
                        <p class="profile-title">Administrator</p>
                    </div>
                    <div>
                        <a href="../logout.php">
                            <input type="button" value="Log out" class="logout-btn btn"></a>
                    </div>
                </div>

                <div class="menu-row">
                    <div class="menu-btn menu-icon-home menu-active menu-icon-appoinment-active">
                        <a href="index.php" class="menu-rows" class="menu-text">Dashboard</a>
                    </div>
                </div>

                <div class="menu-row">
                    <div class="menu-btn menu-icon-doctor menu-active menu-icon-appoinment-active">
                        <a href="doctors.php" class="menu-rows" class="menu-text">Doctor Manager</a>
                    </div>
                </div>

                <div class="menu-row">
                    <div class="menu-btn menu-icon-doctor menu-active menu-icon-appoinment-active">
                        <a href="pharmacist.php" class="menu-rows" class="menu-text">Pharmacist Manager</a>
                    </div>
                </div>

                <div class="menu-row">
                    <div class="menu-btn menu-icon-appoinment menu-active menu-icon-appoinment-active">
                        <a href="appointment.php" class="menu-rows menu-rows-active" class="menu-text">Appointment
                            Manager</a>
                    </div>
                </div>

                <div class="menu-row">
                    <div class="menu-btn menu-icon-settings menu-active menu-icon-appoinment-active">
                        <a href="patient.php" class="menu-rows" class="menu-text">Patient Manager</a>
                    </div>
                </div>

                <div class="menu-row">
                    <div class="menu-btn menu-icon-settings menu-active">
                        <a href="medicine.php" class="menu-rows">Medicine Manager</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="dash-body fade-in">
        <div class="header">
            <p class="heading-main12">Prescription Detail</p>
            <div class="date-info">
                <p class="heading-sub12">Today's Date</p>
                <p class="heading-sub12">
                    <?php
                    date_default_timezone_set('Asia/Kolkata');
                    $today = date('d-m-Y');
                    echo $today;
                    ?>
                </p>
            </div>
        </div>

        <div class="back-containers">
            <a href="appointment.php" class="back-button">
                <button class="btn-primary-softs btn-primary-soft btn">Back</button>
        </a>
        </div>

        <?php
        if (isset($_GET["id"])) {
            $appoid = $_GET["id"];

            $sql = "SELECT *
            FROM prescription p
            JOIN appointment a ON p.appoid = a.appoid
            JOIN doctor d ON p.docid = d.docid
            JOIN patient pt ON a.pid = pt.pid
            JOIN medicine_request r ON p.preid = r.preid
            JOIN medicine m ON r.medicineid = m.medicineid
            JOIN medicine_category mc ON m.categoryid = mc.categoryid
            WHERE a.appoid = ?";

            $stmt = $database->prepare($sql);
            $stmt->bind_param("i", $appoid);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $first = true;
                echo '<div class="table-container">';
                while ($row = $result->fetch_assoc()) {
                    if ($first) {
                        echo "<p>Appointment ID: {$row['appoid']}</p>";
                        echo "<p>Patient: {$row['pname']}</p>";
                        echo "<p>Doctor: {$row['docname']}</p>";
                        echo "<p>Prescription ID: {$row['preid']}</p>";
                        echo "<p>Diagnosis: {$row['predesc']}</p>";
                        echo "<p>Status: {$row['status']}</p>";
                        echo '<div class="medicines"><h4>Medicines:</h4>';
                        $first = false;
                    }

                    echo "<div class='medicine-item'>
                <p>Medicine: {$row['mname']}</p>
                <p>Category: {$row['cname']}</p>
                <p>Description: {$row['cdesc']}</p>
                <p>Quantity: {$row['amount']}</p>
                <p>Notes: {$row['reqdesc']}</p>
              </div>";
                }
                echo '</div></div>';
            } else {
                echo "<p>No prescription found for this appointment.</p>";
            }

            $stmt->close();
        } else {
            echo "<p>Invalid request.</p>";
        }
        ?>
    </div>
</body>
