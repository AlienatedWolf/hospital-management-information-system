<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="../css/admin.css">
    <title>Schedule</title>
</head>

<body>
    <?php
    session_start();
    if (isset($_SESSION["user"])) {
        if (($_SESSION["user"]) == "" or $_SESSION['usertype'] != 'd') {
            header("location: ../login.php");
        } else {
            $useremail = $_SESSION["user"];
        }
    } else {
        header("location: ../login.php");
    }
    include("../connection.php");
    $userrow = $database->query("select * from doctor where docemail='$useremail'");
    $userfetch = $userrow->fetch_assoc();
    $userid = $userfetch["docid"];
    $username = $userfetch["docname"];
    ?>
    <div class="container">
        <div class="menu">
            <div class="menu-container">
                <div class="profile-container">
                    <div>
                        <img src="../img/user.png" alt="" class="profile-img">
                    </div>
                    <div>
                        <p class="profile-title"><?php echo substr($username, 0, 13) ?>..</p>
                        <p class="profile-subtitle"><?php echo substr($useremail, 0, 22) ?></p>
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
                        <a href="appointment.php" class="menu-rows" class="menu-text">Appointment</a>
                    </div>
                </div>

                <div class="menu-row">
                    <div class="menu-btn menu-icon-session menu-active menu-icon-appoinment-active">
                        <a href="schedule.php" class="menu-rows" class="menu-text">Session</a>
                    </div>
                </div>

                <div class="menu-row">
                    <div class="menu-btn menu-icon-appoinment menu-active menu-icon-appoinment-active">
                        <a href="patient.php" class="menu-rows menu-rows-active" class="menu-text">Patient</a>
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
            <p class="heading-main12">Session</p>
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
        <div class="filter-container">
            <div class="filter-form">
                <form action="" method="post">
                    <input type="date" name="sheduledate" id="date" class="input-text filter-container-items">
                    <input type="submit" name="filter" value="Filter"
                        class="btn-primary-soft btn button-icon btn-filter">
                </form>
            </div>
        </div>
        <?php
        $sqlmain = "select schedule.scheduleid,schedule.title,doctor.docname,schedule.scheduledate,schedule.scheduletime,schedule.nop from schedule inner join doctor on schedule.docid=doctor.docid where doctor.docid=$userid ";
        if ($_POST) {
            $sqlpt1 = "";
            if (!empty($_POST["sheduledate"])) {
                $sheduledate = $_POST["sheduledate"];
                $sqlmain .= " and schedule.scheduledate='$sheduledate' ";
            }
        }
        ?>
        <div class="session-list-container">
            <div class="session-list-header">
                <div>Session</div>
                <div>Session Title</div>
                <div>Scheduled Date & Time</div>
                <div>Max Appointment</div>
                <div>Event</div>
            </div>
            <?php
            $result = $database->query($sqlmain);
            if ($result->num_rows == 0) {
                echo '
                <div class="no-results">
                    <p class="heading-main12">We couldn\'t find anything related to your keywords!</p>
                    <a href="schedule.php">
                    <button class="login-btn btn-primary-soft btn">Show All Sessions</button>
                    </a>
                 </div>';
            } else {
                for ($x = 0; $x < $result->num_rows; $x++) {
                    $row = $result->fetch_assoc();
                    $scheduleid = $row["scheduleid"];
                    $title = $row["title"];
                    $docname = $row["docname"];
                    $scheduledate = $row["scheduledate"];
                    $scheduletime = $row["scheduletime"];
                    $nop = $row["nop"];
                    echo '<div class="session-list-row">
                        <div>' . substr($scheduleid, 0, 50) . '</div>
                        <div>' . substr($title, 0, 50) . '</div>
                        <div>' . substr($scheduledate, 0, 50) . ' ' . htmlspecialchars($scheduletime) . '</div>
                        <div>' . substr($nop, 0, length: 50) . '</div>
                        <div class="button-group">
                        <a href="?action=view&id=' . $scheduleid . '" class="non-style-link">
                        <button class="btn-primary-soft btn-primary-soft btn">View</button>
                        <a href="?action=drop&id=' . $scheduleid . '&name=' . $title . '" class="non-style-link">
                        <button class="btn-primary-softs btn-primary-soft btn">Cancel</button>
                        </a>
                        </div>
                    </div>
                    ';
                }
            }
            ?>
        </div>
    </div>
    </div>
    <?php
    if ($_GET) {
        $id = $_GET["id"];
        $action = $_GET["action"];
        if ($action == 'drop') {
            $nameget = $_GET["name"];
            echo '
                <div id="popup1" class="overlay">
                <div class="popup">
                    <center>
                        <h2>Are you sure you want to cancel this session?</h2><br><br>
                        <a class="close" href="schedule.php">&times;</a>
                        <div>
                        <a href="delete-session.php?id=' . $id . '" class="non-style-link"><button class="btn-primary btn"><font class="tn-in-text">&nbsp;Yes&nbsp;</font></button></a>&nbsp;&nbsp;&nbsp;
                        <a href="schedule.php" class="non-style-link"><button class="btn-primary btn"><font class="tn-in-text">&nbsp;&nbsp;No&nbsp;&nbsp;</font></button></a>
                        </div>
                    </center>
                </div>
            </div>
            ';
        } elseif ($action == 'view') {
            $sqlmain = "select schedule.scheduleid,schedule.title,doctor.docname,schedule.scheduledate,schedule.scheduletime,schedule.nop from schedule inner join doctor on schedule.docid=doctor.docid  where  schedule.scheduleid=$id";
            $result = $database->query($sqlmain);
            $row = $result->fetch_assoc();
            $docname = $row["docname"];
            $scheduleid = $row["scheduleid"];
            $title = $row["title"];
            $scheduledate = $row["scheduledate"];
            $scheduletime = $row["scheduletime"];
            $nop = $row['nop'];
            $sqlmain12 = "select * from appointment inner join patient on patient.pid=appointment.pid inner join schedule on schedule.scheduleid=appointment.scheduleid where schedule.scheduleid=$id;";
            $result12 = $database->query($sqlmain12);
            echo '
            <div id="popup1" class="overlay">
            <div class="popup">
                <a class="close" href="schedule.php">&times;</a>
                <div class="content">
                    <h2>View Details</h2><br><br>
                    <div class="detail-item">
                        <label>Session Title:</label>
                        <div>' . $id . '</div>
                    </div>

                    <div class="detail-item">
                        <label>Doctor of This Session:</label>
                        <div>' . $docname . '</div>
                    </div>

                    <div class="detail-item">
                        <label>Scheduled Date:</label>
                        <div>' . $scheduledate . '</div>
                    </div>

                    <div class="detail-item">
                        <label>Scheduled Time:</label>
                        <div>' . $scheduletime . '</div>
                    </div>
                    
                    <div class="detail-item">
                        <label>Patients that already registerd for this session: (' . $result12->num_rows . "/" . $nop . ')</label>
                    </div>
                    <div class="popup-actions">
                        <a href="schedule.php">
                            <button class="btn-primary-soft btn">OK</button>
                        </a>
                    </div>
                </div>
            </div>
            </div>
                    ';
        }
    }
    ?>
    </div>
</body>

</html>
