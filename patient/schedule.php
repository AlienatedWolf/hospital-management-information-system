<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="../css/admin.css">
    <title>Session</title>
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
    $result = $stmt->get_result();
    if ($result && $result->num_rows > 0) {
        $userfetch = $result->fetch_assoc();
        $userid = $userfetch["pid"];
        $username = $userfetch["pname"];
    } else {
        echo "No patient found with the email: " . htmlspecialchars($useremail);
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
    <?php
    $sqlmain = "SELECT schedule.*, doctor.docname, specialties.sname 
    FROM schedule 
    INNER JOIN doctor ON schedule.docid = doctor.docid 
    INNER JOIN specialties ON doctor.specialties = specialties.id 
    WHERE schedule.scheduledate >= '$today' 
    ORDER BY schedule.scheduledate asc, schedule.scheduletime asc";
    $insertkey = "";
    $q = '';
    $searchtype = "All";
    if ($_POST) {
        if (!empty($_POST["search"])) {
            $keyword = $_POST["search"];
            $sqlmain = "SELECT schedule.*, doctor.docname, specialties.sname 
                        FROM schedule 
                        INNER JOIN doctor ON schedule.docid = doctor.docid 
                        INNER JOIN specialties ON doctor.specialties = specialties.id 
                        WHERE schedule.scheduledate >= '$today' 
                        AND (doctor.docname = '$keyword' 
                        OR doctor.docname LIKE '$keyword%' 
                        OR doctor.docname LIKE '%$keyword' 
                        OR doctor.docname LIKE '%$keyword%') 
                        ORDER BY schedule.scheduledate ASC";
            $insertkey = $keyword;
            $searchtype = "Search Result : ";
            $q = '"';
        }
    }
    $result = $database->query($sqlmain);
    ?>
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
        <div>
            <div class="filter-container">
                <?php
                echo '<datalist id="doctors">';
                $list11 = $database->query("SELECT docname, docemail FROM doctor;");
                for ($y = 0; $y < $list11->num_rows; $y++) {
                    $row00 = $list11->fetch_assoc();
                    $d = $row00["docname"];
                    $c = $row00["docemail"];
                    echo "<option value='$d'>";
                }
                echo '</datalist>';
                ?>
                <form action="" method="post" class="header-search">
                    <input type="search" name="search" class="input-text header-searchbar"
                        placeholder="Search doctor name" list="doctors">
                    <input type="submit" name="filter" value="Search"
                        class="btn-primary-soft btn button-icon btn-filter">
                </form>
            </div>
        </div>
        <div class="doctor1-list-container">
            <div class="doctor1-list-header">
                <div>Doctor Name</div>
                <div>Specialty</div>
                <div>Scheduled Date & Time</div>
                <div>Event</div>
            </div>
            <?php
            if ($result->num_rows == 0) {
                echo '<div class="no-results">
                        <p class="heading-main12">We couldn’t find anything related to your keywords!</p>
                        <a class="non-style-link" href="schedule.php">
                            <button class="login-btn btn-primary-soft btn">Show all Sessions</button>
                        </a>
                    </div>';
            } else {
                for ($x = 0; $x < ($result->num_rows); $x++) {
                    $row = $result->fetch_assoc();
                    $scheduleid = $row["scheduleid"];
                    $docname = $row["docname"];
                    $sname = $row["sname"];
                    $scheduledate = $row["scheduledate"];
                    $scheduletime = $row["scheduletime"];
                    if ($scheduleid == "") {
                        break;
                    }
                    echo '
                    <div class="doctor1-list-row">
                        <div>' . substr($docname, 0, 100) . '</div>
                        <div>' . substr($sname, 0, 100) . '</div>
                        <div>' . substr($scheduledate, 0, 50) . ' ' . substr($scheduletime, 0, 50) . '</div>
                        <div class="button-group">
                            <a <a href="booking.php?id=' . $scheduleid . '"><button class="btn-primary btn btn-book">Book Now</button></a>
                        </div>
                    </div>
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
