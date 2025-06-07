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
        if ($_SESSION["user"] == "" || $_SESSION['usertype'] != 'ph') {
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
    $userrow = $database->query("SELECT * FROM pharmacist WHERE paremail='$useremail'");
    $userfetch = $userrow->fetch_assoc();
    $userid = $userfetch["parid"];
    $username = $userfetch["parname"];
    ?>
    <div class="container">
        <div class="menu">
            <div class="menu-container">
                <div class="profile-container">
                    <div>
                        <img src="../img/user.png" alt="" class="profile-img">
                    </div>
                    <div>
                        <p class="profile-title"><?php echo substr($username, 0, 13); ?>..</p>
                        <p class="profile-subtitle"><?php echo substr($useremail, 0, 22); ?></p>
                    </div>
                    <div>
                        <a href="../logout.php">
                            <input type="button" value="Log out" class="logout-btn btn"></a>
                    </div>
                </div>

                <div class="menu-row">
                    <div class="menu-btn menu-icon-home menu-active">
                        <a href="index.php" class="menu-rows">Dashboard</a>
                    </div>
                </div>
                <div class="menu-row">
                    <div class="menu-btn menu-icon-doctor menu-active">
                        <a href="medicine.php" class="menu-rows">Medicine</a>
                    </div>
                </div>
                <div class="menu-row">
                    <div class="menu-btn menu-icon-session menu-active">
                        <a href="medicine-request.php" class="menu-rows">Medicine Request</a>
                    </div>
                </div>
                <div class="menu-row">
                    <div class="menu-btn menu-icon-settings menu-active">
                        <a href="settings.php" class="menu-rows">Setting</a>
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
            <a href="medicine-request.php" class="back-button">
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

            $preid = null;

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
                        $preid = $row['preid'];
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
                echo '<div class="button-containers">
                    <a href="prescription.php?action=approve&preid=' . $preid . '&parid=' . $userid . '" class="non-style-link">
                        <button class="btn-primary-soft btn button-icon">Approve</button>
                    </a>
                    
                    <a href="prescription.php?action=reject&preid=' . $preid . '&parid=' . $userid . '" class="non-style-link">
                        <button class="btn-primary-softs btn-primary-soft btn">Reject</button>
                    </a>       
                </div>';
            } else {
                echo "<p>No prescription found for this appointment.</p>";
            }

            $stmt->close();
        } else {
            echo '
            <div id="popup1" class="overlay">
                <div class="popup">
                    <div class="popup-content">
                        <h2>Success!</h2><br><br>
                        <a class="close" href="medicine-request.php">&times;</a>
                        <div class="popup-actions">
                            <a href="medicine-request.php">
                                <button class="btn-primary-soft btn">OK</button>
                            </a>
                        </div>
                    </div>
                </div>
            </div>';
        }
        ?>
    </div>

    <?php
    if (isset($_GET["action"])) {
        $action = $_GET["action"];

        if (isset($_GET["preid"])) {
            $preid = $_GET["preid"];
        } else {
            $preid = null;
        }

        if ($action == 'approve' && $preid) {
            echo '
            <div id="popup1" class="overlay">
                <div class="popup">
                    <a class="close" href="medicine-request.php">&times;</a>
                    <h2>Are you sure you want to approve this request?</h2><br><br>
                    <form method="POST" action="approve-medicine-request.php">
                        <input type="hidden" name="preid" value="' . htmlspecialchars($preid) . '">
                        <input type="hidden" name="parid" value="' . htmlspecialchars($userid) . '">
                        <button type="submit" class="btn-primary btn">&nbsp;Yes&nbsp;</button>
                        <a href="medicine-request.php" class="non-style-link">
                        <button class="btn-primary btn">&nbsp;&nbsp;No&nbsp;&nbsp;</button>
                        </a>
                    </form>
                </div>
            </div>';
        } elseif ($action == 'reject' && $preid) {
            echo '
            <div id="popup1" class="overlay">
                <div class="popup">
                    <a class="close" href="medicine-request.php">&times;</a>
                    <h2>Are you sure you want to reject this request?</h2><br><br>
                    <form method="POST" action="reject-medicine-request.php">
                        <input type="hidden" name="preid" value="' . htmlspecialchars($preid) . '">
                        <input type="hidden" name="parid" value="' . htmlspecialchars($userid) . '">
                        <button type="submit" class="btn-primary btn">&nbsp;Yes&nbsp;</button>
                        <a href="medicine-request.php" class="non-style-link">
                        <button class="btn-primary btn">&nbsp;&nbsp;No&nbsp;&nbsp;</button>
                        </a>
                    </form>
                </div>
            </div>';
        }
    }
    ?>
</body>

</html>
