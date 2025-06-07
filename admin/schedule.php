<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="../css/admin.css">
    <title>Schedule Manager</title>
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
                        <a href="appointment.php" class="menu-rows menu-rows-active" class="menu-text">Appointment
                            Manager</a>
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
            <p class="heading-main12">Schedule Manager</p>
            <div class="date-info">
                <p class="heading-sub12">Today's Date</p>
                <p class="heading-sub12">
                    <?php
                    date_default_timezone_set('Asia/Kolkata');
                    $today = date('d-m-Y');
                    echo $today;
                    $list110 = $database->query("select  * from  schedule;");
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
        <div class="filter-container3">
            <a href="?action=add-session&id=none&error=0" class="non-style-link">
                <button class="btn-primary-soft btn button-icon">Add a Session</button>
            </a>
        </div>
        <div class="back-container2">
            <a href="doctors.php" class="back-button">
                <button class="btn-primary-softs btn-primary-soft btn">Back</button>
        </a>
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
            $sqlmain = "select schedule.scheduleid,schedule.title,doctor.docname,schedule.scheduledate,schedule.scheduletime,schedule.nop from schedule inner join doctor on schedule.docid=doctor.docid ";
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
            $sqlmain = "select schedule.scheduleid,schedule.title,doctor.docname,schedule.scheduledate,schedule.scheduletime,schedule.nop 
            from schedule 
            inner join doctor on schedule.docid=doctor.docid 
            order by schedule.scheduledate desc, schedule.scheduletime desc";
        }
        ?>
        <div class="schedule1-list-container">
            <div class="schedule1-list-header">
                <div>Session Title</div>
                <div>Doctor</div>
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
                    echo '
                    <div class="schedule1-list-row">
                        <div>' . substr($title, 0, 100) . '</div>
                        <div>' . substr($docname, 0, 50) . '</div>
                        <div>' . substr($scheduledate, 0, 50) . ' ' . substr($scheduletime, 0, 50) . '</div>
                        <div>' . substr($nop, 0, 50) . '</div>
                        <div class="button-group">
                            <a href="?action=view&id=' . $scheduleid . '" class="non-style-link">
                                <button class="btn-primary-soft btn button-icon btn-view">View</button>
                            </a>
                            <a href="?action=drop&id=' . $scheduleid . '&name=' . $title . '" class="non-style-link">
                                <button class="btn-primary-softs btn-primary-soft btn">Remove</button>
                            </a>
                        </div>
                    </div>
                    ';
                }
            }
            ?>
        </div>
        </div>
        <?php
        if ($_GET) {
            $id = $_GET["id"];
            $action = $_GET["action"];
            if ($action == 'add-session') {
                echo '
                <div id="popup1" class="overlay">
                <div class="popup">
                    <a class="close" href="schedule.php">&times;</a>
                    <div class="content">
                        <div class="abc sub-table scrolldown add-doc-form-container">
                        <h2>Add New Session</h2>
                        <form action="add-session.php" method="POST" class="add-new-form">
                                <div>
                                    <label for="title" class="form-label">Session Title:</label>
                                    <input type="text" name="title" class="input-text" placeholder="From 1 to 7" required>
                                </div>

                                <div>
                                    <label for="docid" class="form-label">Select Doctor:</label>
                                    <select name="docid" id="" class="input-text" >
                                    <option value="" disabled selected hidden>Select Doctor</option>
                                </div>';
                $list11 = $database->query("select  * from  doctor order by docname asc;");
                for ($y = 0; $y < $list11->num_rows; $y++) {
                    $row00 = $list11->fetch_assoc();
                    $sn = $row00["docname"];
                    $id00 = $row00["docid"];
                    echo "<option value=" . $id00 . ">$sn</option><br/>";
                }
                ;
                echo ' </select>
                        <div>
                            <label for="nop" class="form-label">Max Appointment:</label>
                            <input type="number" name="nop" class="input-text" placeholder="Max Appointment" required>
                        </div>

                        <div>
                            <label for="date" class="form-label">Schedule Date:</label>
                            <input type="date" name="date" class="input-text" placeholder="Session Date" min="' . date('Y-m-d') . '" required>
                        </div>

                        <div>
                            <label for="time" class="form-label">Schedule Time:</label>
                            <input type="time" name="time" class="input-text" required>
                        </div>
                        <div>
                            <input type="submit" value="Save" class="btn-primary btn btn-book">
                        </div>
                        </form>
                        </div>
                    </div>
                </div>
            </div>
                        ';
            } elseif ($action == 'session-added') {
                $titleget = $_GET["title"];
                echo '
                <div id="popup1" class="overlay">
                    <div class="popup">
                        <h2>Session Placed!</h2><br><br>
                        <a class="close" href="schedule.php">&times;</a>
                    <div>
                        <a href="schedule.php" class="non-style-link"><button class="btn-primary btn"><font class="tn-in-text">&nbsp;&nbsp;OK&nbsp;&nbsp;</font></button></a>
                    </div>
                </div>
            ';
            } elseif ($action == 'drop') {
                $nameget = $_GET["name"];
                echo '
                <div id="popup1" class="overlay">
                <div class="popup">
                    <a class="close" href="schedule.php">&times;</a>
                        <h2>Are you sure you want to remove this session?</h2><br><br>
                        <a href="delete-session.php?id=' . $id . '" class="non-style-link"><button class="btn-primary btn"><font class="tn-in-text">&nbsp;Yes&nbsp;</font></button></a>&nbsp;&nbsp;&nbsp;
                        <a href="schedule.php" class="non-style-link"><button class="btn-primary btn"><font class="tn-in-text">&nbsp;&nbsp;No&nbsp;&nbsp;</font></button>
                    </a>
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
                            <div>' . $title . '</div>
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
                $result = $database->query($sqlmain12);
                if ($result->num_rows == 0) {
                    echo '
                    <div class="no-results">
                        <p class="heading-main12">We couldn\'t find anything related to your keywords!</p>
                        <a href="schedule.php">
                        <button class="login-btn btn-primary-soft btn">Show All Sessions</button>
                        </a>
                    </div>
                    ';
                    for ($x = 0; $x < $result->num_rows; $x++) {
                        $row = $result->fetch_assoc();
                        $apponum = $row["apponum"];
                        $pid = $row["pid"];
                        $pname = $row["pname"];
                        $ptel = $row["ptel"];
                        echo '';
                    }
                }
                echo '
            ';
            }
        }
        ?>
        </div>

</body>

</html>
