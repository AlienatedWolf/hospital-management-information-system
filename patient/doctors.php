<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="../css/admin.css">
    <title>Doctor</title>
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
    $userrow = $database->query("select * from patient where pemail='$useremail'");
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
        <div class="header">
            <p class="heading-main12">Doctor</p>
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
                $list11 = $database->query("select docname, docemail from doctor;");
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

            <?php
            if ($_POST) {
                $keyword = $_POST["search"];
                $sqlmain = "SELECT * FROM doctor 
                WHERE docname='$keyword' 
                OR docname LIKE '$keyword%' 
                OR docname LIKE '%$keyword' 
                OR docname LIKE '%$keyword%'";
            } else {
                $sqlmain = "SELECT * FROM doctor ORDER BY docid DESC";
            }
            ?>
            <div class="doctor-list-container">
                <div class="doctor-list-header">
                    <div>Doctor Name</div>
                    <div>Email</div>
                    <div>Specialties</div>
                    <div>Events</div>
                </div>
                <?php
                $result = $database->query($sqlmain);
                if ($result->num_rows == 0) {
                    echo '
                    <div class="no-results">
                        <p class="heading-main12">We couldn’t find anything related to your keywords!</p>
                        <a class="non-style-link" href="doctors.php">
                            <button class="login-btn btn-primary-soft btn">Show All Doctors</button>
                        </a>
                    </div>';
                } else {
                    while ($row = $result->fetch_assoc()) {
                        $docid = $row["docid"];
                        $name = $row["docname"];
                        $email = $row["docemail"];
                        $spe = $row["specialties"];
                        $spcil_res = $database->query("SELECT sname FROM specialties WHERE id='$spe'");
                        $spcil_name = $spcil_res->fetch_assoc()["sname"];
                        echo '
                        <div class="doctor-list-row">
                            <div>' . htmlspecialchars(substr($name, 0, 100)) . '</div>
                            <div>' . htmlspecialchars(substr($email, 0, length: 50)) . '</div>
                            <div>' . htmlspecialchars(substr($spcil_name, 0, 100)) . '</div>
                            <div class="button-group">
                                <a href="?action=view&id=' . $docid . '" class="non-style-link">
                                    <button class="btn-primary-soft btn button-icon btn-view">View</button>
                                </a>
                                <a href="?action=session&id=' . $docid . '&name=' . urlencode($name) . '" class="non-style-link">
                                    <button class="btn-primary-soft btn button-icon menu-icon-session-active">Sessions</button>
                                </a>
                            </div>
                        </div>';
                    }
                }
                ?>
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
                    <h2>Are you sure?</h2>
                    <a class="close" href="doctors.php">&times;</a>
                    <div class="content">
                        You want to delete this record<br>(' . substr($nameget, 0, 40) . ').
                    </div>
                    <div class="popup-actions">
                        <a href="delete-doctor.php?id=' . $id . '" class="non-style-link">
                            <button class="btn-primary btn">Yes</button>
                        </a>
                        <a href="doctors.php" class="non-style-link">
                            <button class="btn-primary btn">No</button>
                        </a>
                    </div>
                </div>
            </div>            
            ';
                } elseif ($action == 'view') {
                    $sqlmain = "SELECT * FROM doctor WHERE docid=?";
                    $stmt = $database->prepare($sqlmain);
                    $stmt->bind_param("i", $id);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $row = $result->fetch_assoc();
                    $name = $row["docname"];
                    $email = $row["docemail"];
                    $spe = $row["specialties"];
                    $stmt = $database->prepare("select sname from specialties where id=?");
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
                            <a class="close" href="doctors.php">&times;</a>
                            <div class="content">
                                <h2>Doctor Details</h2><br><br>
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
                                    <label>Specialty:</label>
                                    <div>' . $spcil_name . '</div>
                                </div>
                                <div class="popup-actions">
                                    <a href="doctors.php">
                                        <button class="btn-primary-soft btn">OK</button>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                ';
                } elseif ($action == 'session' && isset($_GET["name"])) {
                    $name = $_GET["name"];
                    echo '
                <div id="popup1" class="overlay">
                    <div class="popup">
                        <a class="close" href="doctors.php">&times;</a>
                        <div class="content">
                            <h2>View all sessions for this doctor?</h2><br><br>
                            Doctor name: ' . htmlspecialchars(substr($name, 0, 40)) . '
                        </div>
                        <form action="schedule.php" method="post">
                            <input type="hidden" name="search" value="' . htmlspecialchars($name) . '">
                            <div class="popup-actions">
                                <input type="submit" value="Yes" class="btn-primary btn">
                            </div>
                        </form>
                    </div>
                </div>';
                }
            }
            ?>
        </div>
    </div>
</body>

</html>
