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
                        <a href="appointment.php" class="menu-rows menu-rows-active" class="menu-text">Appointment Manager</a>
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
            <p class="heading-main12">Appointment Manager</p>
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
            <form action="" method="post">
                <div>
                    <select name="docid" id="" class="box filter-container-items">
                        <option value="" disabled selected hidden>Select doctor</option>
                        <?php
                        $list11 = $database->query("select  * from  doctor order by docname asc;");
                        for ($y = 0; $y < $list11->num_rows; $y++) {
                            $row00 = $list11->fetch_assoc();
                            $sn = $row00["docname"];
                            $id00 = $row00["docid"];
                            echo "<option value=" . $id00 . ">$sn</option><br/>";
                        }
                        ;
                        ?>
                    </select>
                    <input type="submit" name="filter" value="Filter"
                        class="btn-primary-soft btn button-icon btn-filter">
                </div>
            </form>
        </div>
        <div class="filter-container1">
            <div class="filter-form">
                <form action="" method="post">
                    <input type="date" name="sheduledate" id="date" class="input-text filter-container-items">
                    <input type="submit" name="filter" value="Filter"
                        class="btn-primary-soft btn button-icon btn-filter">
                </form>
            </div>
        </div>
        <?php
        if ($_POST) {
            $sqlpt1 = "";
            if (!empty($_POST["sheduledate"])) {
                $sheduledate = $_POST["sheduledate"];
                $sqlpt1 = " schedule.scheduledate='$sheduledate' ";
            }
            $sqlpt2 = "";
            if (!empty($_POST["docid"])) {
                $docid = $_POST["docid"];
                $sqlpt2 = " doctor.docid=$docid ";
            }
            $sqlmain = "select appointment.appoid,schedule.scheduleid,schedule.title,doctor.docname,patient.pname,schedule.scheduledate,schedule.scheduletime,appointment.apponum,appointment.appodate from schedule inner join appointment on schedule.scheduleid=appointment.scheduleid inner join patient on patient.pid=appointment.pid inner join doctor on schedule.docid=doctor.docid";
            $sqllist = array($sqlpt1, $sqlpt2);
            $sqlkeywords = array(" where ", " and ");
            $key2 = 0;
            foreach ($sqllist as $key) {
                if (!empty($key)) {
                    $sqlmain .= $sqlkeywords[$key2] . $key;
                    $key2++;
                }
                ;
            }
            ;
        } else {
            $sqlmain = "select appointment.appoid,schedule.scheduleid,schedule.title,doctor.docname,patient.pname,schedule.scheduledate,schedule.scheduletime,appointment.apponum,appointment.appodate from schedule inner join appointment on schedule.scheduleid=appointment.scheduleid inner join patient on patient.pid=appointment.pid inner join doctor on schedule.docid=doctor.docid  order by  schedule.scheduledate desc, schedule.scheduletime desc";
        }
        ?>
        <div class="appointment-list-container">
            <div class="appointment-list-header">
                <div>Name</div>
                <div>Appointment Number</div>
                <div>Doctor</div>
                <div>Session Title</div>
                <div>Session Date & Time</div>
                <div>Event</div>
            </div>
            <?php
            $result = $database->query($sqlmain);
            if ($result->num_rows == 0) {
                echo '<div class="no-results">
                <p class="heading-main12">We couldn\'t find anything related to your keywords!</p>
                <a href="appointment.php">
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
                    <div class="appointment-list-row">
                        <div>' . substr($pname, 0, 100) . '</div>
                        <div>' . substr($apponum, 0, 50) . '</div>
                        <div>' . substr($docname, 0, 100) . '</div>
                        <div>' . substr($title, 0, 20) . '</div>
                        <div>' . substr($scheduledate, 0, 20) . " " . substr($scheduletime, 0, 20) . '</div>
                        <div>
                        <div class="button-group">
                        <a href="prescription.php?id=' . $appoid . '" class="non-style-link">
                            <button class="btn-primary-soft btn button-icon btn-view">Prescription</button>
                        </a>
                        <a href="?action=update&id=' . $appoid . '&name=' . $pname . '" class="non-style-link">
                            <button class="btn-primary-soft btn button-icon btn-view">Update</button>
                        </a>
                        <a href="?action=drop&id=' . $appoid . '&name=' . $pname . '&session=' . $title . '&apponum=' . $apponum . '" class="non-style-link">
                            <button class="btn-primary-softs btn-primary-soft btn">Cancel</button>
                        </a>
                        </div>
                        </a>
                    </div>
                </div>';
                }
            }
            ?>
        </div>
    </div>
    <?php
    if ($_GET) {
        $id = $_GET["id"];
        $action = $_GET["action"];
        if ($action == 'drop') {
            $nameget = $_GET["name"];
            $session = $_GET["session"];
            $apponum = $_GET["apponum"];
            echo '
            <div id="popup1" class="overlay">
                <div class="popup">
                    <a class="close" href="appointment.php">&times;</a>
                        <h2>Are you sure you want to cancel this appointment?</h2><br><br>
                        Patient Name:&nbsp;' . substr($nameget, 0, 100) . '<br>
                        Appointment number:&nbsp;' . substr($apponum, 0, 20) . '<br><br>
                        <a href="delete-appointment.php?id=' . $id . '" class="non-style-link"><button class="btn-primary btn"><font class="tn-in-text">&nbsp;Yes&nbsp;</font></button></a>&nbsp;&nbsp;&nbsp;
                        <a href="appointment.php" class="non-style-link"><button class="btn-primary btn"><font class="tn-in-text">&nbsp;&nbsp;No&nbsp;&nbsp;</font></button>
                    </a>
                </div>
            </div>     
            ';
        } elseif ($action == 'update') {
                $nameget = $_GET["name"];
                echo '
                <div id="popup1" class="overlay">
                    <div class="popup">
                        <a class="close" href="appointment.php">&times;</a>
                        <h2>Select Status</h2><br>
                        Patient Name: <b>' . htmlspecialchars($nameget) . '</b><br><br>
                        <form action="update-status.php" method="post">
                            <input type="hidden" name="appoid" value="' . $id . '">
                            <select name="status" class="box">
                                <option value="pending">Pending</option>
                                <option value="finished">Finished</option>
                            </select><br><br>
                            <button type="submit" class="btn-primary btn">Update</button>
                            <a href="appointment.php" class="non-style-link">
                                <button type="button" class="btn-primary btn">Cancel</button>
                            </a>
                        </form>
                    </div>
                </div>';

        }
    }
    ?>
    </div>
</body>

</html>
