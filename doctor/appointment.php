<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="../css/admin.css">
    <title>Appointment</title>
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
            <p class="heading-main12">Appointment</p>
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
        $sqlmain = "select appointment.appoid,schedule.scheduleid,schedule.title,doctor.docname,patient.pname,schedule.scheduledate,schedule.scheduletime,appointment.apponum,appointment.appodate from schedule inner join appointment on schedule.scheduleid=appointment.scheduleid inner join patient on patient.pid=appointment.pid inner join doctor on schedule.docid=doctor.docid  where  doctor.docid=$userid AND appointment.status != 'finished'";
        if ($_POST) {
            if (!empty($_POST["sheduledate"])) {
                $sheduledate = $_POST["sheduledate"];
                $sqlmain .= " and schedule.scheduledate='$sheduledate' ";
            }
            ;
        }
        ?>
        <div class="doctor-list-container">
            <div class="doctor-list-header">
                <div>Name</div>
                <div>Appointment Number</div>
                <div>Session Date & Time</div>
                <div>Event</div>
            </div>
            <?php
            $result = $database->query($sqlmain);
            if ($result->num_rows == 0) {
                echo '
                <div class="no-results">
                <p class="heading-main12">We couldn’t find anything related to your keywords!</p>
                <a class="non-style-link" href="appointment.php">
                    <button class="login-btn btn-primary-soft btn">Show All Appointments</button>
                </a>
            </div>';
            } else {
                for ($x = 0; $x < $result->num_rows; $x++) {
                    $row = $result->fetch_assoc();
                    $appoid = $row["appoid"];
                    $scheduleid = $row["scheduleid"];
                    $title = $row["title"];
                    $docname = $row["docname"];
                    $scheduledate = $row["scheduledate"];
                    $scheduletime = $row["scheduletime"];
                    $pname = $row["pname"];
                    $apponum = $row["apponum"];
                    $appodate = $row["appodate"];
                    echo '
                    <div class="doctor-list-row">
                        <div class="doctor-name">' . htmlspecialchars(substr($pname, 0, 100)) . '</div>
                        <div class="appointment-numbers">' . htmlspecialchars(substr($apponum, 0, 50)) . '</div>
                        <div class="scheduled-date">' . htmlspecialchars(substr($scheduledate, 0, 50)) . ' ' . htmlspecialchars($scheduletime) . '</div>
                        <div class="button-group">
                            <a href="prescription.php?id=' . $appoid . '" class="non-style-link">
                                <button class="btn-primary-soft btn button-icon btn-view">Prescription</button>
                            </a>
                            <a href="?action=done&id=' . $appoid . '&name=' . $pname . '" class="non-style-link">
                                <button class="btn-primary-soft btn button-icon btn-view">Finish</button>
                            </a>
                            <a href="?action=drop&id=' . $appoid . '&name=' . $pname . '&session=' . $title . '&apponum=' . $apponum . '" class="non-style-link">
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
        $action = $_GET["action"];
        if ($action == 'drop') {
            $nameget = $_GET["name"];
            $apponum = $_GET["apponum"];
            echo '
             <div id="popup1" class="overlay">
                 <div class="popup">
                     <center>
                         <h2>Are you sure you want to cancel this appointment?</h2><br><br>
                         <a class="close" href="appointment.php">&times;</a>
                         <div class="content">
                             Patient Name&nbsp;:' . substr($nameget, 0, 100) . '<br>
                             Appointment number&nbsp;: ' . substr($apponum, 0, 50) . '<br><br>
                         </div>
                            <a href="delete-appointment.php?id=' . $appoid . '" class="non-style-link"><button class="btn-primary btn"><font class="tn-in-text">&nbsp;Yes&nbsp;</font></button></a>&nbsp;&nbsp;&nbsp;
                            <a href="appointment.php" class="non-style-link"><button class="btn-primary btn"><font class="tn-in-text">&nbsp;&nbsp;No&nbsp;&nbsp;</font></button></a>
                         </div>
                     </center>
                 </div>
             </div>
             ';
        } elseif ($action == 'done') {
            $action = $_GET["action"];
            $appoid = $_GET["id"];
            $nameget = $_GET["name"];
            $apponum = $_GET["apponum"];
            echo '
            <div id="popup1" class="overlay">
                <div class="popup">
                    <center>
                        <h2>Mark this appointment as finished?</h2><br><br>
                        <a class="close" href="appointment.php">&times;</a>
                        <div class="content">
                            Appointment ID&nbsp;:' . substr($appoid, 0, 100) . '<br>
                            Patient Name&nbsp;: ' . substr($nameget, 0, 50) . '<br><br>
                        </div>
                        <a href="appointment-completed.php?id=' . $appoid . '" class="non-style-link">
                            <button class="btn-primary btn"><font class="tn-in-text">&nbsp;Yes&nbsp;</font></button>
                        </a>&nbsp;&nbsp;&nbsp;
                        <a href="appointment.php" class="non-style-link">
                            <button class="btn-primary btn"><font class="tn-in-text">&nbsp;&nbsp;No&nbsp;&nbsp;</font></button>
                        </a>
                    </center>
                </div>
            </div>';
        }
    }
        
    ?>
</body>

</html>
