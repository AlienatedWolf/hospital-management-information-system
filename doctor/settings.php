<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="../css/admin.css">
    <title>Setting</title>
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
            <p class="heading-main12">Account Setting</p>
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

        <?php
        $patientrow = $database->query("select  * from  patient;");
        $doctorrow = $database->query("select  * from  doctor;");
        $appointmentrow = $database->query("select  * from  appointment where appodate>='$today';");
        $schedulerow = $database->query("select  * from  schedule where scheduledate='$today';");
        ?>
        <div class="settings-options">
            <div class="setting-item">
                <a href="?action=edit&id=<?php echo $userid ?>&error=0" class="non-style-link">
                    <div class="dashboard-items setting-tabs">
                        <div class="dashboard-icons-setting"></div>
                        <div class="setting-text">
                            <div class="h1-dashboard">Account Setting</div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="setting-item">
                <a href="?action=view&id=<?php echo $userid ?>" class="non-style-link">
                    <div class="dashboard-items setting-tabs">
                        <div class="dashboard-icons-setting"></div>
                        <div class="setting-text">
                            <div class="h1-dashboard">View Account Details</div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="setting-item">
                <a href="?action=drop&id=<?php echo $userid . '&name=' . $username ?>" class="non-style-link">
                    <div class="dashboard-items setting-tabs">
                        <div class="dashboard-icons-setting"></div>
                        <div class="setting-text">
                            <div class="h1-dashboard">Delete Account</div>
                        </div>
                    </div>
                </a>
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
                        <h2>Are you sure you want to delete your account?</h2><br><br>
                        <a class="close" href="settings.php">&times;</a>
                        <div>
                            <a href="delete-doctor.php?id=' . $id . '" class="non-style-link">
                                <button class="btn-primary btn">&nbsp;Yes&nbsp;</button>
                            </a>&nbsp;&nbsp;&nbsp;
                            <a href="settings.php" class="non-style-link">
                                <button class="btn-primary btn">&nbsp;&nbsp;No&nbsp;&nbsp;</button>
                            </a>
                        </div>
                    </center>
                </div>
            </div>
            ';
        } elseif ($action == 'view') {
            $sqlmain = "select * from doctor where docid='$id'";
            $result = $database->query($sqlmain);
            $row = $result->fetch_assoc();
            $name = $row["docname"];
            $email = $row["docemail"];
            $spe = $row["specialties"];
            $spcil_res = $database->query("select sname from specialties where id='$spe'");
            $spcil_array = $spcil_res->fetch_assoc();
            $spcil_name = $spcil_array["sname"];
            $nic = $row['docnic'];
            $tele = $row['doctel'];
            echo '
                <div id="popup1" class="overlay">
                <div class="popup">
                    <a class="close" href="settings.php">&times;</a>
                    <div class="content">
                        <h2>My Details</h2><br><br>
                        
                        <div class="detail-item">
                            <label>Name:</label>
                            <div>' . $name . '</div>
                        </div>

                        <div class="detail-item">
                            <label>Email:</label>
                            <div>' . $email . '</div>
                        </div>

                        <div class="detail-item">
                            <label>NIK:</label>
                            <div>' . $nic . '</div>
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
                            <a href="settings.php">
                                <button class="btn-primary-soft btn">OK</button>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            ';
        } elseif ($action == 'edit') {
            $sqlmain = "select * from doctor where docid='$id'";
            $result = $database->query($sqlmain);
            $row = $result->fetch_assoc();
            $name = $row["docname"];
            $email = $row["docemail"];
            $spe = $row["specialties"];
            $spcil_res = $database->query("select sname from specialties where id='$spe'");
            $spcil_array = $spcil_res->fetch_assoc();
            $spcil_name = $spcil_array["sname"];
            $nic = $row['docnic'];
            $tele = $row['doctel'];
            $error_1 = $_GET["error"];
            $errorlist = array(
                '1' => '<label for="promter" class="form-label";">Already have an account for this Email address.</label>',
                '2' => '<label for="promter" class="form-label";">Password Conformation Error! Reconfirm Password</label>',
                '3' => '<label for="promter" class="form-label";"></label>',
                '4' => "",
                '0' => '',
            );
            if ($error_1 != '4') {
                echo '
                    <div id="popup1" class="overlay">
                    <div class="popup">
                        <a class="close" href="settings.php">&times;</a>
                        <div class="content">
                            <div class="abc sub-table scrolldown add-doc-form-container">
                            <h2>Edit Data</h2>
                                <div>
                                    ' . $errorlist[$error_1] . '
                                </div>

                                <div>
                                    <p>User ID: ' . $id . '</p>
                                </div>
                                <form action="edit-doc.php" method="POST" class="add-new-form">

                                    <input type="hidden" name="id00" value="' . $id . '">
                                    <input type="hidden" name="oldemail" value="' . $email . '">

                                    <div>
                                        <label for="Email" class="form-label">Email:</label>
                                        <input type="email" name="email" class="input-text" placeholder="Email Address" value="' . $email . '" required>
                                    </div>

                                    <div>
                                        <label for="name" class="form-label">Name:</label>
                                        <input type="text" name="name" class="input-text" placeholder="Doctor Name" value="' . $name . '" required>
                                    </div>

                                    <div>
                                        <label for="nic" class="form-label">NIK:</label>
                                        <input type="text" name="nic" class="input-text" placeholder="NIC Number" value="' . $nic . '" required>
                                    </div>

                                    <div>
                                        <label for="tele" class="form-label">Telephone:</label>
                                        <input type="tel" name="Tele" class="input-text" placeholder="Telephone Number" value="' . $tele . '" required>
                                    </div>

                                    <div>
                                        <label for="sname" class="form-label">Specialty:</label>
                                        <select name="spec" id="" class="input-text" placeholder="Specialty" value="' . $spcil_name . '" required>';
                $list11 = $database->query("select  * from  specialties;");
                for ($y = 0; $y < $list11->num_rows; $y++) {
                    $row00 = $list11->fetch_assoc();
                    $sn = $row00["sname"];
                    $id00 = $row00["id"];
                    $selected = ($sn == $spcil_name) ? 'selected' : '';
                    echo "<option value=\"$id00\" $selected>$sn</option>";
                }
                ;
                echo '       </select>
                                    </div>

                                    <div>
                                        <label for="password" class="form-label">Password:</label>
                                        <input type="password" name="password" class="input-text" placeholder="Define a Password" required>
                                    </div>

                                    <div>
                                        <label for="cpassword" class="form-label">Confirm Password:</label>
                                        <input type="password" name="cpassword" class="input-text" placeholder="Confirm Password" required>
                                    </div>

                                    <div>
                                        <input type="submit" value="Save" class="btn-primary btn btn-book">
                                    </div>
                                    </form>
                                    </div>
                                </div>
                            </div>
                        </div>                   ';
            } else {
                echo '
                        <div id="popup1" class="overlay">
                            <div class="popup">
                                <div class="popup-content">
                                    <h2>Edit Successfully!</h2><br><br>
                                    <a class="close" href="settings.php">&times;</a>
                                    <div class="popup-actions">
                                        <a href="settings.php">
                                            <button class="btn-primary-soft btn">OK</button>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
            ';
            }
        }
    }
    ?>
</body>

</html>
