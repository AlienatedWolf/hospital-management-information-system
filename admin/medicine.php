<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="../css/admin.css">
    <title>Medicine</title>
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
            <p class="heading-main12">Medicine Manager</p>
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
            echo '<datalist id="medicines">';
            $list11 = $database->query("SELECT * FROM medicine;");
            for ($y = 0; $y < $list11->num_rows; $y++) {
                $row00 = $list11->fetch_assoc();
                $c = $row00["mname"];
                echo "<option value='$c'><br/>";
            }
            ;
            echo ' </datalist>';
            ?>
            <form action="" method="post" class="header-search">
                <input type="search" name="search" class="input-text header-searchbar"
                    placeholder="Search medicine" list="medicines">
                <input type="submit" name="submit_search" value="Search" class="btn-primary-soft btn button-icon btn-filter">
            </form>
        </div>
        <div class="filter-container1">
            <a href="?action=add&id=none&error=0" class="non-style-link">
                <button class="btn-primary-soft btn button-icon">Add New Medicine</button>
            </a>
        </div>
        <div class="filter-container2">
            <a href="medicine-category.php" class="non-style-link">
                <button class="btn-primary-soft btn button-icon">Medicine Category</button>
            </a>
        </div>
        <?php
        if ($_POST) {
            $keyword = $_POST["search"];
            $sqlmain = "SELECT m.medicineid, m.mname, m.stock, m.categoryid, c.cname 
            FROM medicine AS m 
            LEFT JOIN medicine_category AS c ON m.categoryid = c.categoryid 
            WHERE m.mname LIKE '%$keyword%' OR c.cname LIKE '%$keyword%' 
            ORDER BY m.mname ASC";                  
        } else {
            $sqlmain = "SELECT m.medicineid, m.mname, m.stock, m.categoryid, c.cname FROM medicine AS m LEFT JOIN medicine_category AS c ON m.categoryid = c.categoryid ORDER BY m.mname ASC";
        }
        ?>
        <div class="doctor1-list-container">
            <div class="doctor1-list-header">
                <div>Medicine Name</div>
                <div>Medicine Category</div>
                <div>Stock</div>
                <div>Event</div>
            </div>
            <?php
            $result = $database->query($sqlmain);
            if ($result->num_rows == 0) {
                echo '
                <div class="no-results">
                    <p class="heading-main12">We couldn\'t find anything related to your keywords!</p>
                    <a href="medicine.php">
                    <button class="login-btn btn-primary-soft btn">Show All Medicines</button>
                    </a>
                </div>';
            } else {
                for ($x = 0; $x < $result->num_rows; $x++) {
                    $row = $result->fetch_assoc();
                    $medicineid = $row["medicineid"];
                    $mname = $row["mname"];
                    $stock = $row["stock"];
                    $cname = $row["cname"];
                    $categoryid = $row["categoryid"];
                    $cname_res = $database->query("SELECT cname FROM medicine_category WHERE categoryid = '$categoryid'");
                    $cname_array = $cname_res->fetch_assoc();
                    $cnames = $cname_array["cname"];
                    echo '
                    <div class="doctor1-list-row">
                        <div>' . substr($mname, 0, 100) . '</div>
                        <div>' . substr($cnames, 0, 100) . '</div>
                        <div>' . substr($stock, 0, 50) . '</div>
                        <div class="button-group">
                            <a href="?action=edit&id=' . $medicineid . '&error=0" class="non-style-link">
                                <button class="btn-primary-soft btn button-icon btn-view">Edit</button>
                            </a>
                            <a href="?action=view&id=' . $medicineid . '" class="non-style-link">
                                <button class="btn-primary-soft btn button-icon btn-view">View</button>
                            </a>
                            <a href="?action=drop&id=' . $medicineid . '&name=' . $mname . '" class="non-style-link">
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
                    <a class="close" href="medicine.php">&times;</a>
                    <h2>Are you sure you want to remove this medicine?</h2><br><br>
                    Medicine Name:&nbsp;' . substr(htmlspecialchars($nameget), 0, 100) . '<br><br>
                    <a href="delete-medicine.php?id=' . $id . '" class="non-style-link">
                        <button class="btn-primary btn"><font class="tn-in-text">&nbsp;Yes&nbsp;</font></button>
                    </a>&nbsp;&nbsp;&nbsp;
                    <a href="medicine.php" class="non-style-link">
                        <button class="btn-primary btn"><font class="tn-in-text">&nbsp;&nbsp;No&nbsp;&nbsp;</font></button>
                    </a>
                </div>
            </div>';
        } elseif ($action == 'view') {
            $sqlmain = "SELECT m.medicineid, m.mname, m.stock, m.categoryid, m.price, c.cname, c.cdesc FROM medicine AS m LEFT JOIN medicine_category AS c ON m.categoryid = c.categoryid WHERE m.medicineid = '$id'";
            $result = $database->query($sqlmain);
            $row = $result->fetch_assoc();
            $mname = $row["mname"];
            $stock = $row["stock"];
            $categoryid = $row["categoryid"];
            $cnames = $row["cname"];
            $cdescs = $row["cdesc"];
            $price = $row["price"];
            echo '
            <div id="popup1" class="overlay">
            <div class="popup">
                <a class="close" href="medicine.php">&times;</a>
                <div class="content">
                    <h2>Medicine Details</h2><br><br>
                    <div class="detail-item">
                        <label>Medicine Name:</label>
                        <div>' . $mname . '</div>
                    </div>

                    <div class="detail-item">
                        <label>Category:</label>
                        <div>' . $cnames . '</div>
                    </div>

                    <div class="detail-item">
                        <label>Description:</label>
                        <div>' . $cdescs . '</div>
                    </div>

                    <div class="detail-item">
                        <label>Current Stock:</label>
                        <div>' . $stock . '</div>
                    </div>

                    <div class="detail-item">
                        <label>Price:</label>
                        <div>' . 'Rp' . number_format($price, 0, '.', ',') . '</div>
                    </div>

                    <div class="popup-actions">
                        <a href="medicine.php">
                            <button class="btn-primary-soft btn">OK</button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        ';
        } elseif ($action == 'edit') {
            $sqlmain = "SELECT * FROM medicine WHERE medicineid = '$id'";
            $result = $database->query($sqlmain);
            $row = $result->fetch_assoc();
        
            $mname = $row["mname"];
            $stock = $row["stock"];
            $categoryid = $row["categoryid"];
            $price = $row["price"];
        
            $error_1 = $_GET["error"];
            $errorlist = array(
                '1' => '<label for="promter" class="form-label">This medicine already exists.</label>',
                '2' => '',
                '3' => '<label for="promter" class="form-label">Invalid form submission.</label>',
                '4' => '',
                '0' => '',
            );
            if ($error_1 != '4') {
                echo '
                <div id="popup1" class="overlay">
                <div class="popup">
                    <a class="close" href="medicine.php">&times;</a>
                    <div class="content">
                        <div class="abc sub-table scrolldown add-doc-form-container">' . 
                    $errorlist[$error_1] . '
                    <h2>Edit Medicine Data</h2>
                    <div>' . $errorlist[$error_1] . '</div>
                    <form action="edit-medicine.php" method="POST" class="add-new-form">
                        <input type="hidden" name="id00" value="' . $id . '">
                        
                        <div>
                            <label for="mname" class="form-label">Medicine Name:</label>
                            <input type="text" name="mname" class="input-text" placeholder="Medicine Name" value="' . $mname . '" required>
                        </div>
        
                        <div>
                            <label for="stock" class="form-label">Stock:</label>
                            <input type="number" name="stock" class="input-text" placeholder="Stock Quantity" value="' . $stock . '" required>
                        </div>
        
                        <div>
                            <label for="categoryid" class="form-label">Category:</label>
                            <select name="categoryid" class="input-text" required>';
                            $categoryList = $database->query("SELECT * FROM medicine_category;");
                            while ($categoryRow = $categoryList->fetch_assoc()) {
                                $selected = ($categoryid == $categoryRow['categoryid']) ? 'selected' : '';
                                echo "<option value=\"" . $categoryRow['categoryid'] . "\" $selected>" . $categoryRow['cname'] . "</option>";
                            }
                echo '  </select>
                        </div>
        
                        <div>
                            <label for="price" class="form-label">Price:</label>
                            <input type="number" name="price" class="input-text" placeholder="Price" value="' . $price . '" required>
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
                '1' => '<label for="promter" class="form-label">This medicine already exists.</label>',
                '2' => '',
                '3' => '<label for="promter" class="form-label">Invalid form submission.</label>',
                '4' => "",
                '0' => '',
            );
        
            if ($error_1 != '4') {
                echo '
                <div id="popup1" class="overlay">
                <div class="popup">
                    <a class="close" href="medicine.php">&times;</a>
                    <div class="content">
                        <div class="abc sub-table scrolldown add-doc-form-container">
                            <h2>Add New Medicine</h2>
                            <div>' . $errorlist[$error_1] . '</div>
                            <form action="add-medicine.php" method="POST" class="add-new-form">
        
                                <div>
                                    <label for="mname" class="form-label">Medicine Name:</label>
                                    <input type="text" name="mname" class="input-text" placeholder="Medicine Name" required>
                                </div>
        
                                <div>
                                    <label for="stock" class="form-label">Stock:</label>
                                    <input type="number" name="stock" class="input-text" placeholder="Stock Quantity" required>
                                </div>
        
                                <div>
                                    <label for="categoryid" class="form-label">Category:</label>
                                    <select name="categoryid" class="input-text" required>';
                
                $categoryList = $database->query("SELECT * FROM medicine_category ORDER BY cname ASC;");
                while ($categoryRow = $categoryList->fetch_assoc()) {
                    echo "<option value=\"" . $categoryRow['categoryid'] . "\">" . $categoryRow['cname'] . "</option>";
                }
        
                echo '
                                    </select>
                                </div>
        
                                <div>
                                    <label for="price" class="form-label">Price:</label>
                                    <input type="number" name="price" class="input-text" placeholder="Price" required>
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
                            <h2>Medicine Added Successfully!</h2><br><br>
                            <a class="close" href="medicine.php">&times;</a>
                            <div class="popup-actions">
                                <a href="medicine.php">
                                    <button class="btn-primary-soft btn">OK</button>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>';
            };
        };        
    };
    ?>
    </div>
    </div>
</body>

</html>
