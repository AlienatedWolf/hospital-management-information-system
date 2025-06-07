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
        if (($_SESSION["user"]) == "" or $_SESSION['usertype'] != 'p') {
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
    $userrow = $stmt->get_result();
    $userfetch = $userrow->fetch_assoc();
    $userid = $userfetch["pid"];
    $username = $userfetch["pname"];
    $sqlmain = "select appointment.appoid,schedule.scheduleid,schedule.title,doctor.docname,patient.pname,schedule.scheduledate,schedule.scheduletime,appointment.apponum,appointment.appodate from schedule inner join appointment on schedule.scheduleid=appointment.scheduleid inner join patient on patient.pid=appointment.pid inner join doctor on schedule.docid=doctor.docid  where  patient.pid=$userid AND appointment.status != 'finished' ";
    if ($_POST) {
        if (!empty($_POST["sheduledate"])) {
            $sheduledate = $_POST["sheduledate"];
            $sqlmain .= " and schedule.scheduledate='$sheduledate' ";
        }
        ;
    }
    $sqlmain .= "order by appointment.apponum  desc";
    $result = $database->query($sqlmain);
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
                        <a href="doctors.php" class="menu-rows" class="menu-text">Doctor</a>
                    </div>
                </div>

                <div class="menu-row">
                    <div class="menu-btn menu-icon-session menu-active menu-icon-appoinment-active">
                        <a href="schedule.php" class="menu-rows" class="menu-text">Session</a>
                    </div>
                </div>

                <div class="menu-row">
                    <div class="menu-btn menu-icon-appoinment menu-active menu-icon-appoinment-active">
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

        <div class="bookings">
            <div class="scroll">
                <div class="sub-table scrolldown">
                    <div class="booking-items">
                        <?php
                        if ($result->num_rows == 0) {
                            echo '
                            <div class="no-results">
                            <p class="heading-main12">We couldn\'t find anything related to your keywords!</p>
                            <a href="appointment.php">
                                <button class="login-btn btn-primary-soft btn">Show All Appointments</button>
                            </a>
                        </div>';
                        } else {
                            for ($x = 0; $x < $result->num_rows; $x++) {
                                $row = $result->fetch_assoc();
                                if (!isset($row)) {
                                    break;
                                }

                                $scheduleid = $row["scheduleid"];
                                $title = $row["title"];
                                $docname = $row["docname"];
                                $scheduledate = $row["scheduledate"];
                                $scheduletime = $row["scheduletime"];
                                $apponum = $row["apponum"];
                                $appodate = $row["appodate"];
                                $appoid = $row["appoid"];

                                if ($scheduleid == "") {
                                    break;
                                }

                                echo '
                                <div class="booking-card">
                                    <p class="cardheader">Booking Card</p><br>
                                    <div class="h3-search">
                                        Reference Number: OC-000-' . $appoid . '
                                    </div>
                                    <div class="appointment-number">
                                        Appointment Number: <br><br> <span class="h1-search">0' . $apponum . '</span>
                                    </div>
                                    <div class="h3-search">
                                        ' . substr($docname, 0, 50) . '
                                    </div>
                                    <div class="h4-search">
                                        Scheduled Date: ' . $scheduledate . '<br>
                                        Starts: <b>@' . substr($scheduletime, 0, 5) . '</b>
                                    </div>
                                    <a href="?action=drop&id=' . $appoid . '&title=' . $title . '&doc=' . $docname . '">
                                        <button class="login-btn btn-primary-soft btn">Cancel Booking</button>
                                    </a>
                                </div>
                                                            ';
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php
    if ($_GET) {
        $id = $_GET["id"];
        $action = $_GET["action"];
        if ($action == 'booking-added') {
            echo '
            <div id="popup1" class="overlay">
                    <div class="popup">
                        <h2>Booking successfully!</h2><br><br>
                        <a class="close" href="appointment.php">&times;</a>
                    <div class="content">
                        Your Appointment number is ' . $id . '<br><br>
                    </div>
                    <div>
                        <a href="appointment.php" class="non-style-link"><button class="btn-primary btn"><font class="tn-in-text">&nbsp;&nbsp;OK&nbsp;&nbsp;</font></button></a>
                    </div>
            </div>
            ';
        } elseif ($action == 'drop') {
            $docname = $_GET["doc"];
            echo '
            <div id="popup1" class="overlay">
                    <div class="popup">
                    <center>
                        <h2>Are you sure you want to cancel this appointment?</h2> <br><br>
                        <a class="close" href="appointment.php">&times;</a>
                        <div class="content">
                            Doctor name&nbsp;: ' . substr($docname, 0, 100) . '<br><br>
                        </div>
                        <div>
                            <a href="delete-appointment.php?id=' . $id . '" class="non-style-link"><button class="btn-primary btn"><font class="tn-in-text">&nbsp;Yes&nbsp;</font></button></a>&nbsp;&nbsp;&nbsp;
                            <a href="appointment.php" class="non-style-link"><button class="btn-primary btn"><font class="tn-in-text">&nbsp;&nbsp;No&nbsp;&nbsp;</font></button></a>
                        </div>
                    </center>
                </div>
            </div>
            ';
        } elseif ($action == 'view') {
            $sqlmain = "select * from doctor where docid=?";
            $stmt = $database->prepare($sqlmain);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $name = $row["docname"];
            $email = $row["docemail"];
            $spe = $row["specialties"];
            $sqlmain = "select sname from specialties where id=?";
            $stmt = $database->prepare($sqlmain);
            $stmt->bind_param("s", $spe);
            $stmt->execute();
            $spcil_res = $stmt->get_result();
            $spcil_array = $spcil_res->fetch_assoc();
            $spcil_name = $spcil_array["sname"];
            $nic = $row['docnic'];
            $tele = $row['doctel'];
            echo '
            <div id="popup1" class="overlay">
                    <div class="popup">
                    <center>
                        <h2></h2>
                        <a class="close" href="doctors.php">&times;</a>
                        <div class="content">
                        </div>
                        <div>
                            <p style="padding: 0;margin: 0;text-align: left;font-size: 25px;font-weight: 500;">View Details.</p><br><br>
                            <div class="label-td">
                                <label for="name" class="form-label">Name: </label>
                                ' . $name . '<br><br>
                            </div>
                            <div class="label-td">
                                <label for="Email" class="form-label">Email: </label>
                                ' . $email . '<br><br>
                            </div>
                            <div class="label-td">
                                <label for="nic" class="form-label">NIC: </label>
                                ' . $nic . '<br><br>
                            </div>
                            <div class="label-td">
                                <label for="Tele" class="form-label">Telephone: </label>
                                ' . $tele . '<br><br>
                            </div>
                            <div class="label-td">
                                <label for="spec" class="form-label">Specialties: </label>
                                ' . $spcil_name . '<br><br>
                            </div>
                            <div>
                                <a href="doctors.php"><input type="button" value="OK" class="login-btn btn-primary-soft btn" ></a>
                            </div>
                        </div>
                    </center>
                    <br><br>
            </div>
            </div>
            ';
        }
    }
    ?>
    </div>
</body>

</html>
