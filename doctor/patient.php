<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="../css/admin.css">
    <title>Patient</title>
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
    <?php
    $selecttype = "My";
    $current = "My Patients Only";
    if ($_POST) {
        if (isset($_POST["search"])) {
            $keyword = $_POST["search12"];
            $sqlmain = "select * from patient where pemail='$keyword' or pname='$keyword' or pname like '$keyword%' or pname like '%$keyword' or pname like '%$keyword%' ";
            $selecttype = "my";
        }
        if (isset($_POST["filter"])) {
            if (isset($_POST["showonly"]) && $_POST["showonly"] == 'all') {
                $sqlmain = "select * from patient";
                $selecttype = "All";
                $current = "All Patients";
            } else {
                $sqlmain = "SELECT DISTINCT patient.* 
                FROM patient 
                INNER JOIN appointment ON patient.pid = appointment.pid 
                INNER JOIN schedule ON schedule.scheduleid = appointment.scheduleid 
                WHERE schedule.docid = $userid";
                $selecttype = "My";
                $current = "My Patients Only";
            }
        }
    } else {
        $sqlmain = "SELECT DISTINCT patient.* 
        FROM patient 
        INNER JOIN appointment ON patient.pid = appointment.pid 
        INNER JOIN schedule ON schedule.scheduleid = appointment.scheduleid 
        WHERE schedule.docid = $userid";
        $selecttype = "My";
    }
    ?>
    <div class="dash-body fade-in">
        <div class="header">
            <p class="heading-main12">Patient</p>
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
            <?php
            echo '<datalist id="patient">';
            $list11 = $database->query($sqlmain);
            for ($y = 0; $y < $list11->num_rows; $y++) {
                $row00 = $list11->fetch_assoc();
                $d = $row00["pname"];
                echo "<option value='$d'><br/>";
            }
            echo ' </datalist>';
            ?>
            <form action="" method="post" class="header-search">
                <input type="search" name="search12" class="input-text header-searchbar"
                    placeholder="Search patient name" list="patient">
                <input type="submit" name="search" value="Search" class="btn-primary-soft btn button-icon btn-filter">
            </form>
        </div>

        <div class="filter-container1">
            <form action="" method="post">
                <div>
                    <select name="showonly" id="" class="box filter-container-items">
                        <option value="" disabled selected hidden><?php echo $current ?></option>
                        <option value="my">My Patients Only</option>
                        <option value="all">All Patients</option>
                    </select>
                    <input type="submit" name="filter" value=" Filter"
                        class="btn-primary-soft btn button-icon btn-filter">
                </div>
            </form>
        </div>

        <div class="patient-list-container">
            <div class="patient-list-header">
                <div>Name</div>
                <div>Email</div>
                <div>Birthdate</div>
                <div>Event</div>
            </div>
            <?php
            $result = $database->query($sqlmain);
            if ($result->num_rows == 0) {
                echo '<div class="no-results">
                <p class="heading-main12">We couldn\'t find anything related to your keywords!</p>
                <a href="patient.php">
                    <button class="login-btn btn-primary-soft btn">Show All Patients</button>
                </a>
            </div>';
            } else {
                for ($x = 0; $x < $result->num_rows; $x++) {
                    $row = $result->fetch_assoc();
                    $pid = $row["pid"];
                    $name = $row["pname"];
                    $email = $row["pemail"];
                    $nic = $row["pnic"];
                    $dob = $row["pdob"];
                    $tel = $row["ptel"];
                    echo '
                        <div class="patient-list-row">
                            <div>' . substr($name, 0, 100) . '</div>
                            <div>' . substr($email, 0, 50) . '</div>
                            <div>' . substr($dob, 0, 20) . '</div>
                            <div>
                            <a href="?action=view&id=' . $pid . '" class="non-style-link">
                                <button class="btn-primary-soft btn button-icon btn-view">
                                    View
                                </button>
                            </a>
                        </div>
                    </div>';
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
        $sqlmain = "select * from patient where pid='$id'";
        $result = $database->query($sqlmain);
        $row = $result->fetch_assoc();
        $name = $row["pname"];
        $email = $row["pemail"];
        $nic = $row["pnic"];
        $dob = $row["pdob"];
        $tele = $row["ptel"];
        $address = $row["paddress"];
        echo '
            <div id="popup1" class="overlay">
            <div class="popup">
                <a class="close" href="patient.php">&times;</a>
                <div class="content">
                    <h2>Patient Details</h2><br><br>
                    <div class="detail-item">
                        <label>Patient ID:</label>
                        <div>' . $id . '</div>
                    </div>

                    <div class="detail-item">
                        <label>Name:</label>
                        <div>' . $name . '</div>
                    </div>

                    <div class="detail-item">
                        <label>Email:</label>
                        <div>' . $email . '</div>
                    </div>

                    <div class="detail-item">
                        <label>Telephone:</label>
                        <div>' . $tele . '</div>
                    </div>
                    
                    <div class="detail-item">
                        <label>Address:</label>
                        <div>' . $address . '</div>
                    </div>

                    <div class="detail-item">
                        <label>Birthdate:</label>
                        <div>' . $dob . '</div>
                    </div>

                    <div class="popup-actions">
                        <a href="patient.php">
                            <button class="btn-primary-soft btn">OK</button>
                        </a>
                    </div>
                </div>
            </div>
        </div>';
    }
    ;
    ?>
    </div>
</body>

</html>
