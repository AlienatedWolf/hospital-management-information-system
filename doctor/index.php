<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="../css/index.css">
    <title>Dashboard</title>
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
                            <input type="button" value="Log out" class="logout-btn btn">
                        </a>
                    </div>
                </div>

                <div class="menu-row">
                    <div class="menu-btn menu-icon-home menu-active">
                        <a href="index.php" class="menu-rows">Dashboard</a>
                    </div>
                </div>

                <div class="menu-row">
                    <div class="menu-btn menu-icon-doctor menu-active">
                        <a href="appointment.php" class="menu-rows">Appointment</a>
                    </div>
                </div>

                <div class="menu-row">
                    <div class="menu-btn menu-icon-session menu-active">
                        <a href="schedule.php" class="menu-rows">Session</a>
                    </div>
                </div>

                <div class="menu-row">
                    <div class="menu-btn menu-icon-appoinment menu-active">
                        <a href="patient.php" class="menu-rows menu-rows-active">Patient</a>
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
        <?php
        date_default_timezone_set('Asia/Kolkata');
        $today = date('d-m-Y');
        $patientrow = $database->query("select * from patient;");
        $doctorrow = $database->query("select * from doctor;");
        $appointmentrow = $database->query("select  * from  appointment where appodate>='$today' and status != 'finished';");
        $schedulerow = $database->query("select * from schedule where scheduledate='$today';");
        ?>
        <div class="index-header2">
            <h3>Welcome <?php echo $username ?>!</h3>
            <p>Thanks for joining us. You can view your daily schedule, and access patient appointments.</p>
        </div>

        <h2 class="status-title">Current Status</h2>
        <div class="dashboard-container">
            <div class="dashboard-items">
                <div>
                    <div class="h1-dashboard"><?php echo $doctorrow->num_rows ?></div>
                    <div class="h3-dashboard">Available Doctors</div>
                </div>
            </div>
            <div class="dashboard-items">
                <div>
                    <div class="h1-dashboard"><?php echo $patientrow->num_rows ?></div>
                    <div class="h3-dashboard">Patients</div>
                </div>
            </div>
            <div class="dashboard-items">
                <div>
                    <div class="h1-dashboard"><?php echo $appointmentrow->num_rows ?></div>
                    <div class="h3-dashboard">Booking List</div>
                </div>
            </div>
            <div class="dashboard-items">
                <div>
                    <div class="h1-dashboard"><?php echo $schedulerow->num_rows ?></div>
                    <div class="h3-dashboard">Today Sessions</div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
