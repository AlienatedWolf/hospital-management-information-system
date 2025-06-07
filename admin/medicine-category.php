<!DOCTYPE html>
<html lang="en">

<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="../css/animations.css">
<link rel="stylesheet" href="../css/main.css">
<link rel="stylesheet" href="../css/admin.css">
<title>Medicine Category Manager</title>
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
            <p class="heading-main12">Medicine Category Manager</p>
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
            echo '<datalist id="medicine-categories">';
            $list11 = $database->query("select * from medicine_category order by cname asc;");
            for ($y = 0; $y < $list11->num_rows; $y++) {
                $row00 = $list11->fetch_assoc();
                $d = $row00["cname"];
                echo "<option value='$d'><br/>";
            }
            ;
            echo ' </datalist>';
            ?>
            <form action="" method="post" class="header-search">
                <input type="search" name="search" class="input-text header-searchbar" placeholder="Search category"
                    list="medicine-categories">
                <input type="submit" name="submit_search" value="Search"
                    class="btn-primary-soft btn button-icon btn-filter">
            </form>
        </div>
        <div class="filter-container3">
            <a href="?action=add&id=none&error=0" class="non-style-link">
                <button class="btn-primary-soft btn button-icon">Add New Category</button>
            </a>
        </div>
        <div class="back-container2">
            <a href="medicine.php" class="back-button">
                <button class="btn-primary-softs btn-primary-soft btn">Back</button>
            </a>
        </div>
        <?php
        if ($_POST) {
            $keyword = $_POST["search"];

            $sqlmain = "select * from medicine_category where categoryid='$keyword' or cname='$keyword' or cname like '$keyword%' or cname like '%$keyword' or cname like '%$keyword%' order by cname asc";
        } else {
            $sqlmain = "select * from medicine_category order by cname asc";
        }
        ?>
        <div class="medcategory-list-container">
            <div class="medcategory-list-header">
                <div>Category</div>
                <div>Description</div>
                <div>Event</div>
            </div>
            <?php
            $result = $database->query($sqlmain);
            if ($result->num_rows == 0) {
                echo '
                <div class="no-results">
                    <p class="heading-main12">We couldn\'t find anything related to your keywords!</p>
                    <a href="medicine-category.php">
                    <button class="login-btn btn-primary-soft btn">Show All Categories</button>
                    </a>
                </div>';
            } else {
                for ($x = 0; $x < $result->num_rows; $x++) {
                    $row = $result->fetch_assoc();
                    $categoryid = $row["categoryid"];
                    $cname = $row["cname"];
                    $cdesc = $row["cdesc"];
                    echo '
                    <div class="medcategory-list-row">
                        <div>' . substr($cname, 0, 100) . '</div>
                        <div>' . substr($cdesc, 0, 250) . '</div>
                        <div class="button-group">
                            <a href="?action=edit&id=' . $categoryid . '&error=0" class="non-style-link">
                                <button class="btn-primary-soft btn button-icon btn-view">Edit</button>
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
    
        if ($action == 'edit') {
            $sqlmain = "SELECT * FROM medicine_category WHERE categoryid = '$id'";
            $result = $database->query($sqlmain);
            $row = $result->fetch_assoc();

            $cname = $row["cname"];
            $cdesc = $row["cdesc"];
    
            $error_1 = $_GET["error"];
            $errorlist = array(
                '1' => '<label for="promter" class="form-label">This category already exists.</label>',
                '2' => '',
                '3' => '<label for="promter" class="form-label">Invalid form submission.</label>',
                '4' => '',
                '0' => '',
            );
            if ($error_1 != '4') {
                echo '
                <div id="popup1" class="overlay">
                <div class="popup">
                    <a class="close" href="medicine-category.php">&times;</a>
                    <div class="content">
                        <div class="abc sub-table scrolldown add-doc-form-container">' . 
                    $errorlist[$error_1] . '
                    <h2>Edit Category</h2>
                    <div>' . $errorlist[$error_1] . '</div>
                    <form action="edit-medicine-category.php" method="POST" class="add-new-form">
                        <input type="hidden" name="id00" value="' . $id . '">
                        
                        <div>
                            <label for="cname" class="form-label">Category:</label>
                            <input type="text" name="cname" class="input-text" placeholder="Category Name" value="' . $cname . '" required>
                        </div>
    
                        <div>
                            <label for="cdesc" class="form-label">Description:</label>
                            <input type="text" name="cdesc" class="input-text" placeholder="Category Description" value="' . $cdesc . '" required>
                        </div>

                        <div>
                            <input type="submit" value="Save" class="btn-primary btn btn-book">
                        </div>
                    </form>
                    </div>
                </div>
                </div>
                </div>';
            }
        } elseif ($action == 'add') {
            $error_1 = $_GET["error"];
            $errorlist = array(
                '1' => '<label for="promter" class="form-label">This category already exists.</label>',
                '2' => '',
                '3' => '<label for="promter" class="form-label">Invalid form submission.</label>',
                '4' => "",
                '0' => '',
            );
    
            if ($error_1 != '4') {
                echo '
                <div id="popup1" class="overlay">
                <div class="popup">
                    <a class="close" href="medicine-category.php">&times;</a>
                    <div class="content">
                        <div class="abc sub-table scrolldown add-doc-form-container">
                            <h2>Add New Category</h2>
                            <div>' . $errorlist[$error_1] . '</div>
                            <form action="add-medicine-category.php" method="POST" class="add-new-form">
    
                                <div>
                                    <label for="cname" class="form-label">Category:</label>
                                    <input type="text" name="cname" class="input-text" placeholder="Category Name" required>
                                </div>
    
                                <div>
                                    <label for="cdesc" class="form-label">Description:</label>
                                    <input type="text" name="cdesc" class="input-text" placeholder="Category Description" required>
                                </div>
                                <div>
                                    <input type="submit" value="Save" class="btn-primary btn btn-book">
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                </div>';
            } else {
                echo '
                <div id="popup1" class="overlay">
                    <div class="popup">
                        <div class="popup-content">
                            <h2>Category Added Successfully!</h2><br><br>
                            <a class="close" href="medicine-category.php">&times;</a>
                            <div class="popup-actions">
                                <a href="medicine-category.php">
                                    <button class="btn-primary-soft btn">OK</button>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>';
            }
        }
    }
    ?>
    
    </div>
    </div>
</body>

</html>
