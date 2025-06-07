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
            <p class="heading-main12">Doctor Manager</p>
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
            echo '<datalist id="doctors">';
            $list11 = $database->query("select  docname, docemail from doctor order by docname desc;");
            for ($y = 0; $y < $list11->num_rows; $y++) {
                $row00 = $list11->fetch_assoc();
                $d = $row00["docname"];
                echo "<option value='$d'><br/>";
            }
            ;
            echo ' </datalist>';
            ?>
            <form action="" method="post" class="header-search">
                <input type="search" name="search" class="input-text header-searchbar"
                    placeholder="Search doctor" list="doctors">
                <input type="submit" name="submit_search" value="Search" class="btn-primary-soft btn button-icon btn-filter">
            </form>
        </div>
        <div class="filter-container1">
            <a href="?action=add&id=none&error=0" class="non-style-link">
                <button class="btn-primary-soft btn button-icon">Add New Doctor</button>
            </a>
        </div>
        <div class="filter-container2">
            <a href="schedule.php" class="non-style-link">
                <button class="btn-primary-soft btn button-icon">Schedule</button>
            </a>
        </div>
        <?php
        if ($_POST) {
            $keyword = $_POST["search"];

            $sqlmain = "select * from doctor where docemail='$keyword' or docname='$keyword' or docname like '$keyword%' or docname like '%$keyword' or docname like '%$keyword%' order by docname desc";
        } else {
            $sqlmain = "select * from doctor order by docname desc";
        }
        ?>
        <div class="doctor1-list-container">
            <div class="doctor1-list-header">
                <div>Name</div>
                <div>Email</div>
                <div>Specialty</div>
                <div>Event</div>
            </div>
            <?php
            $result = $database->query($sqlmain);
            if ($result->num_rows == 0) {
                echo '
                <div class="no-results">
                    <p class="heading-main12">We couldn\'t find anything related to your keywords!</p>
                    <a href="doctors.php">
                    <button class="login-btn btn-primary-soft btn">Show All Doctors</button>
                    </a>
                </div>';
            } else {
                for ($x = 0; $x < $result->num_rows; $x++) {
                    $row = $result->fetch_assoc();
                    $docid = $row["docid"];
                    $name = $row["docname"];
                    $email = $row["docemail"];
                    $spe = $row["specialties"];
                    $spcil_res = $database->query("select sname from specialties where id='$spe'");
                    $spcil_array = $spcil_res->fetch_assoc();
                    $spcil_name = $spcil_array["sname"];
                    echo '
                    <div class="doctor1-list-row">
                        <div>' . substr($name, 0, 100) . '</div>
                        <div>' . substr($email, 0, 50) . '</div>
                        <div>' . substr($spcil_name, 0, 50) . '</div>
                        <div class="button-group">
                            <a href="?action=edit&id=' . $docid . '&error=0" class="non-style-link">
                                <button class="btn-primary-soft btn button-icon btn-view">Edit</button>
                            </a>
                            <a href="?action=view&id=' . $docid . '" class="non-style-link">
                                <button class="btn-primary-soft btn button-icon btn-view">View</button>
                            </a>
                            <a href="?action=drop&id=' . $docid . '&name=' . $name . '" class="non-style-link">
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
        if ($action == 'drop') {
            $nameget = $_GET["name"];
            echo '
            <div id="popup1" class="overlay">
                <div class="popup">
                    <a class="close" href="doctors.php">&times;</a>
                        <h2>Are you sure you want to remove this doctor?</h2><br><br>
                        Doctor Name:&nbsp;' . substr($nameget, 0, 100) . '<br><br>
                        <a href="delete-doctor.php?id=' . $id . '" class="non-style-link"><button class="btn-primary btn"><font class="tn-in-text">&nbsp;Yes&nbsp;</font></button></a>&nbsp;&nbsp;&nbsp;
                        <a href="doctors.php" class="non-style-link"><button class="btn-primary btn"><font class="tn-in-text">&nbsp;&nbsp;No&nbsp;&nbsp;</font></button>
                    </a>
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
                            <a href="doctors.php">
                                <button class="btn-primary-soft btn">OK</button>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            ';
        } elseif ($action == 'add') {
            $error_1 = $_GET["error"];
            $errorlist = array(
                '1' => '<label for="promter" class="form-label";">Already have an account for this Email address.</label>',
                '2' => '<label for="promter" class="form-label";">Password Conformation Error! Reconform Password</label>',
                '3' => '<label for="promter" class="form-label";"></label>',
                '4' => "",
                '0' => '',
            );
            if ($error_1 != '4') {
                echo '
                <div id="popup1" class="overlay">
                <div class="popup">
                    <a class="close" href="doctors.php">&times;</a>
                    <div class="content">
                        <div class="abc sub-table scrolldown add-doc-form-container">
                        <h2>Add New Doctor</h2>
                            <div>
                                ' . $errorlist[$error_1] . '
                            </div>
                            <form action="add-new.php" method="POST" class="add-new-form">
                                <div>
                                    <label for="name" class="form-label">Name:</label>
                                    <input type="text" name="name" class="input-text" placeholder="Doctor Name" required>
                                </div>

                                <div>
                                    <label for="name" class="form-label">Email:</label>
                                    <input type="email" name="email" class="input-text" placeholder="Email Address" required>
                                </div>

                                <div>
                                    <label for="nic" class="form-label">NIK:</label>
                                    <input type="text" name="nic" class="input-text" placeholder="NIK Number" required>
                                </div>

                                <div>
                                    <label for="tele" class="form-label">Telephone:</label>
                                    <input type="tel" name="Tele" class="input-text" placeholder="Telephone Number" required>
                                </div>

                                <div>
                                    <label for="sname" class="form-label">Specialty:</label>
                                    <select name="spec" id="" class="input-text" >
                                </div>
                                ';
                $list11 = $database->query("select  * from  specialties order by sname asc;");
                for ($y = 0; $y < $list11->num_rows; $y++) {
                    $row00 = $list11->fetch_assoc();
                    $sn = $row00["sname"];
                    $id00 = $row00["id"];
                    echo "<option value=" . $id00 . ">$sn</option>";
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
                        </div>   
            ';
            } else {
                echo '
                    <div id="popup1" class="overlay">
                    <div class="popup">
                        <div class="popup-content">
                            <h2>Doctor Added Successfully!</h2><br><br>
                            <a class="close" href="settings.php">&times;</a>
                            <div class="popup-actions">
                                <a href="doctors.php">
                                    <button class="btn-primary-soft btn">OK</button>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
        ';
            }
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
                '2' => '<label for="promter" class="form-label";">Password Conformation Error! Reconform Password</label>',
                '3' => '<label for="promter" class="form-label";"></label>',
                '4' => "",
                '0' => '',
            );
            if ($error_1 != '4') {
                echo '
                <div id="popup1" class="overlay">
                <div class="popup">
                    <a class="close" href="doctors.php">&times;</a>
                    <div class="content">
                        <div class="abc sub-table scrolldown add-doc-form-container">' .
                    $errorlist[$error_1]
                    . '<h2>Edit Doctor Data</h2>
                    <div>
                        ' . $errorlist[$error_1] . '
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
            </div>
                            ';
            } else {
                echo '
                <div id="popup1" class="overlay">
                <div class="popup">
                    <div class="popup-content">
                        <h2>Edit Successfully!</h2><br><br>
                        <a class="close" href="settings.php">&times;</a>
                        <div class="popup-actions">
                            <a href="doctors.php">
                                <button class="btn-primary-soft btn">OK</button>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
                ';
            }
            ;
        }
        ;
    }
    ;
    ?>
    </div>
    </div>
</body>

</html>
