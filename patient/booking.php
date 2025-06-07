<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="../css/admin.css">
    <title>Booking</title>
</head>

<body>
    <?php
    session_start();

    if (isset($_SESSION["user"])) {
        if (($_SESSION["user"]) == "" || $_SESSION['usertype'] != 'p') {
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
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $userfetch = $result->fetch_assoc();
        $userid = $userfetch["pid"];
        $username = $userfetch["pname"];
    } else {
        echo "No patient found with email: " . htmlspecialchars($useremail);
        exit;
    }

    date_default_timezone_set('Asia/Kolkata');
    $today = date('Y-m-d');
    ?>
    <div class="container">
        <div class="menu">
            <div class="menu-container">
                <div class="profile-container">
                    <div>
                        <img src="../img/user.png" alt="" class="profile-img">
                    </div>
                    <div>
                        <p class="profile-title"><?php echo substr($username, 0, 50) ?>..</p>
                        <p class="profile-subtitle"><?php echo substr($useremail, 0, 50) ?></p>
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
                        <a href="doctors.php" class="menu-rows" class="menu-text">Doctor</a>
                    </div>
                </div>

                <div class="menu-row">
                    <div class="menu-btn menu-icon-session menu-active menu-icon-appoinment-active">
                        <a href="schedule.php" class="menu-rows" class="menu-text">Session</a>
                    </div>
                </div>

                <div class="menu-row">
                    <div
                        class="menu-btn menu-icon-appoinment menu-active menu-icon-appoinment-active menu-active menu-icon-appoinment-active">
                        <a href="appointment.php" class="menu-rows menu-rows-active" class="menu-text">Appointment</a>
                    </div>
                </div>

                <div class="menu-row">
                    <div class="menu-btn menu-icon-settings menu-active menu-icon-appoinment-active">
                        <a href="settings.php" class="menu-rows" class="menu-text">Setting</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="dash-body fade-in">
        <div class="header">
            <p class="heading-main12">Booking Confirmation</p>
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
            <a href="schedule.php" class="back-button">
                <button class="btn-primary-softs btn-primary-soft btn">Back</button>
        </a>
        </div>

        <div class="schedule-details">
            <div class="session-info">
                <?php
                if ($_GET) {
                    if (isset($_GET["id"])) {
                        $id = $_GET["id"];
                        $sqlmain = "select * from schedule inner join doctor on schedule.docid=doctor.docid where schedule.scheduleid=? order by schedule.scheduledate desc";
                        $stmt = $database->prepare($sqlmain);
                        $stmt->bind_param("i", $id);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        $row = $result->fetch_assoc();
                        $scheduleid = $row["scheduleid"];
                        $docname = $row["docname"];
                        $scheduledate = $row["scheduledate"];
                        $scheduletime = $row["scheduletime"];
                        $sql2 = "select * from appointment where scheduleid=$id";
                        $result12 = $database->query($sql2);
                        $apponum = ($result12->num_rows) + 1;
                        echo '
                            <form action="add-booking.php" method="post">
                                <input type="hidden" name="scheduleid" value="' . $scheduleid . '" >
                                <input type="hidden" name="apponum" value="' . $apponum . '" >
                                <input type="hidden" name="date" value="' . $today . '" >
                        ';
                        echo '
                            <div class="session-details">
                                <div class="session-title">Session Details</div><br>
                                <div class="session-info-text">
                                    Doctor name: ' . $docname . '<br>
                                    Session Scheduled Date: ' . $scheduledate . '<br>
                                    Session Starts: ' . $scheduletime . '<br><br>
                                </div>
                            </div>
                            <div class="appointment-number">
                                        Your Appointment Number: <br><br> <span class="h1-search">0' . $apponum . '</span>
                            </div>
                            <div class="book-now">
                                <input type="Submit" class="btn-primary btn btn-book" value="Book Now" name="booknow">
                            </div>
                        </form>
                        ';
                    }
                }
                ?>
            </div>
        </div>
    </div>
    </div>
</body>

</html>
