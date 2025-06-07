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
        if ($_SESSION["user"] == "" || $_SESSION['usertype'] != 'ph') {
            header("location: ../login.php");
            exit();
        } else {
            $useremail = $_SESSION["user"];
        }
    } else {
        header("location: ../login.php");
        exit();
    }

    include("../connection.php");
    $userrow = $database->query("SELECT * FROM pharmacist WHERE paremail='$useremail'");
    $userfetch = $userrow->fetch_assoc();
    $userid = $userfetch["parid"];
    $username = $userfetch["parname"];
    ?>

    <div class="container">
        <div class="menu">
            <div class="menu-container">
                <div class="profile-container">
                    <div><img src="../img/user.png" alt="" class="profile-img"></div>
                    <div>
                        <p class="profile-title"><?php echo substr($username, 0, 13); ?>..</p>
                        <p class="profile-subtitle"><?php echo substr($useremail, 0, 22); ?></p>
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
                        <a href="medicine.php" class="menu-rows">Medicine</a>
                    </div>
                </div>
                <div class="menu-row">
                    <div class="menu-btn menu-icon-session menu-active">
                        <a href="medicine-request.php" class="menu-rows">Medicine Request</a>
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
        <div class="header">
            <p class="heading-main12">Medicine Request</p>
            <div class="date-info">
                <p class="heading-sub12">Today's Date</p>
                <p class="heading-sub12">
                    <?php
                    date_default_timezone_set('Asia/Kolkata');
                    echo date('d-m-Y');
                    ?>
                </p>
            </div>
        </div>

        <?php
        if ($_POST) {
            $keyword = $database->real_escape_string($_POST["search"]);
            $sqlmain = "SELECT pr.preid, ap.appoid, pat.pname, dr.docname
                        FROM medicine_request AS mr
                        JOIN prescription AS pr ON mr.preid = pr.preid
                        JOIN doctor AS dr ON pr.docid = dr.docid
                        JOIN appointment AS ap ON pr.appoid = ap.appoid
                        JOIN patient AS pat ON ap.pid = pat.pid
                        WHERE (dr.docname LIKE '%$keyword%' OR pat.pname LIKE '%$keyword%')
                        AND mr.status NOT IN ('approved', 'rejected')
                        GROUP BY ap.appoid
                        ORDER BY ap.appoid ASC;";
        } else {
            $sqlmain = "SELECT pr.preid, ap.appoid, pat.pname, dr.docname
                        FROM medicine_request AS mr
                        JOIN prescription AS pr ON mr.preid = pr.preid
                        JOIN doctor AS dr ON pr.docid = dr.docid
                        JOIN appointment AS ap ON pr.appoid = ap.appoid
                        JOIN patient AS pat ON ap.pid = pat.pid
                        WHERE mr.status NOT IN ('approved', 'rejected')
                        GROUP BY ap.appoid
                        ORDER BY ap.appoid ASC;";
        }
        ?>

        <div class="request-list-container">
            <div class="request-list-header">
                <div>Appointment ID</div>
                <div>Patient Name</div>
                <div>Doctor Name</div>
                <div>Event</div>
            </div>

            <?php
            $result = $database->query($sqlmain);
            if ($result->num_rows == 0) {
                echo '
                    <div class="no-results">
                        <p class="heading-main12">We couldn\'t find anything related to your keywords!</p>
                        <a href="medicine-request.php">
                            <button class="login-btn btn-primary-soft btn">Show All Request</button>
                        </a>
                    </div>';
            } else {
                while ($row = $result->fetch_assoc()) {
                    $appoid = $row["appoid"];
                    $pname = $row["pname"];
                    $docname = $row["docname"];
                    $preid = $row['preid'];
                    echo '
                    <div class="request-list-row">
                        <div>' . htmlspecialchars($appoid) . '</div>
                        <div>' . htmlspecialchars($pname) . '</div>
                        <div>' . htmlspecialchars($docname) . '</div>
                        <div class="button-group">
                        <a href="prescription.php?id=' . $appoid . '&preid=' . $preid . '" class="non-style-link">
                                <button class="btn-primary-soft btn button-icon btn-view">Prescription</button>
                            </a>
                        </div>
                    </div>';
                }
            }
            ?>
        </div>
    </div>
</body>

</html>
