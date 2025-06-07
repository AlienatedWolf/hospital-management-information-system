<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="../css/admin.css">
    <title>Medicine Request</title>
</head>

<body>
    <?php
    session_start();
    if (isset($_SESSION["user"])) {
        if ($_SESSION["user"] == "" || $_SESSION['usertype'] != 'd') {
            header("location: ../login.php");
        } else {
            $useremail = $_SESSION["user"];
        }
    } else {
        header("location: ../login.php");
    }

    include("../connection.php");
    $userrow = $database->query("SELECT * FROM doctor WHERE docemail='$useremail'");
    $userfetch = $userrow->fetch_assoc();
    $userid = $userfetch["docid"];
    $username = $userfetch["docname"];

    $preid = isset($_GET['preid']) ? $_GET['preid'] : '';

    $medicines = $database->query("SELECT * FROM medicine");

    $medicine_count = isset($_POST['medicine_count']) ? $_POST['medicine_count'] : 1;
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
            <p class="heading-main12">Medicine Request</p>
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

        <div class="form-container">
            <form action="add-medicine-request.php" method="POST">
                <input type="hidden" name="preid" value="<?php echo $preid; ?>">

                <?php
                $medicine_count = isset($_POST['medicine_count']) ? $_POST['medicine_count'] : 1;

                for ($i = 0; $i < $medicine_count; $i++) {
                    ?>
                    <div class="form-group">
                        <label for="medicineid">Select Medicine:</label>
                        <select name="medicineid[]" required>
                            <?php while ($medicine = $medicines->fetch_assoc()) { ?>
                                <option value="<?php echo $medicine['medicineid']; ?>">
                                    <?php echo $medicine['mname']; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="amount">Amount:</label>
                        <input type="number" name="amount[]" required min="1" placeholder="Enter the amount of medicine">
                    </div>

                    <div class="form-group">
                        <label for="reqdesc">Description:</label>
                        <textarea name="reqdesc[]" rows="4" cols="80" placeholder="Enter description of medicine request"
                            required></textarea>
                    </div>
                    <?php
                }
                ?>
                <div class="button-container">
                    <button type="submit" name="medicine_count" value="<?php echo $medicine_count + 1; ?>"
                        class="btn-primary-soft btn left-btn">Add More</button>
                    <button type="submit" name="submit" class="btn-primary-soft btn right-btn">Submit</button>
                </div>
            </form>
        </div>
    </div>
    <?php
    if (isset($_GET["action"]) && $_GET["action"] == 'request-added') {
        $id = isset($_GET["preid"]) ? $_GET["preid"] : '';
        echo '
        <div id="popup1" class="overlay">
            <div class="popup">
                <h2>Medicine Request Successfully Submitted</h2><br><br>
                <a class="close" href="medicine-request.php">&times;</a>
                <div class="content">
                    Your medicine request has been successfully submitted!<br><br>
                </div>
                <div>
                    <a href="appointment.php" class="non-style-link"><button class="btn-primary btn"><font class="tn-in-text">&nbsp;&nbsp;OK&nbsp;&nbsp;</font></button></a>
                </div>
            </div>
        </div>';
        }
    ?>

</body>

</html>
