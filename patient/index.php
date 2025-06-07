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
        <?php
        date_default_timezone_set('Asia/Kolkata');
        $today = date('d-m-Y');
        $patientrow = $database->query("select  * from  patient;");
        $doctorrow = $database->query("select * from doctor;");
        $appointmentrow = $database->query("select  * from  appointment where appodate>='$today' and status != 'finished';");
        $schedulerow = $database->query("select  * from  schedule where scheduledate='$today';");
        ?>
        <div class="index-header2">
            <h3>Welcome <?php echo $username ?>!</h3>
            <p>Track your past and upcoming appointments, and find out the expected arrival time of your doctor or
                medical consultant.</p>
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
        <h2 class="upcoming-booking-title">Your Upcoming Booking</h2>
        <div class="upcoming-booking-container">
            <?php
            $nextweek = date("d-m-Y", strtotime("+1 week"));
            $sqlmain = "select * from schedule 
            inner join appointment on schedule.scheduleid=appointment.scheduleid 
            inner join patient on patient.pid=appointment.pid 
            inner join doctor on schedule.docid=doctor.docid  
            where patient.pid=$userid and schedule.scheduledate>='$today' and appointment.status != 'finished' 
            order by schedule.scheduledate asc";
            $result = $database->query($sqlmain);

            if ($result->num_rows == 0) {
                echo '<div class="no-results">
                <p>Nothing to show here!</p>
                </div>';
            } else {
                while ($row = $result->fetch_assoc()) {
                    $scheduleid = $row["scheduleid"];
                    $apponum = $row["apponum"];
                    $docname = $row["docname"];
                    $scheduledate = $row["scheduledate"];
                    $scheduletime = $row["scheduletime"];

                    echo "<div class='upcoming-card'>
                            <div class='upcoming-title'>Appointment #$apponum</div>
                            <div class='upcoming-detail'>Doctor: " . substr($docname, 0, 20) . "</div>
                            <div class='upcoming-detail'>Scheduled: " . substr($scheduledate, 0, 10) . " " . substr($scheduletime, 0, 5) . "</div>
                        </div>";
                }
            }
            ?>
        </div>
    </div>
</body>

</html>
