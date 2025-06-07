<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/animations.css">
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/signup.css">
    <title>Create Account</title>
</head>

<body>
    <?php
    session_start();
    $_SESSION["user"] = "";
    $_SESSION["usertype"] = "";
    date_default_timezone_set('Asia/Kolkata');
    $date = date('Y-m-d');
    $_SESSION["date"] = $date;
    include("connection.php");
    if ($_POST) {
        $result = $database->query("select * from webuser");
        $fname = $_SESSION['personal']['fname'];
        $lname = $_SESSION['personal']['lname'];
        $name = $fname . " " . $lname;
        $address = $_SESSION['personal']['address'];
        $nic = $_SESSION['personal']['nic'];
        $dob = $_SESSION['personal']['dob'];
        $email = $_POST['newemail'];
        $tele = $_POST['tele'];
        $newpassword = $_POST['newpassword'];
        $cpassword = $_POST['cpassword'];
        if ($newpassword == $cpassword) {
            $sqlmain = "select * from webuser where email=?;";
            $stmt = $database->prepare($sqlmain);
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows == 1) {
                $error = '<label for="promter" class="form-label"</label>';
            } else {
                $database->query("insert into webuser values('$email','p')");
                $database->query("insert into patient(pemail,pname,ppassword, paddress, pnic,pdob,ptel) values('$email','$name','$newpassword','$address','$nic','$dob','$tele');");
                $_SESSION["user"] = $email;
                $_SESSION["usertype"] = "p";
                $_SESSION["username"] = $fname;
                header('Location: patient/index.php');
                $error = '<label for="promter" class="form-label"</label>';
            }
        } else {
            $error = '<label for="promter" class="form-label"</label>';
        }
    } else {

        $error = '<label for="promter" class="form-label"></label>';
    }
    ?>
    <div class="container fade-in">
        <p class="header-text">Create Account</p>

        <form action="" method="POST">
            <div class="form-body">
                <div class="label-td">
                    <label for="newemail" class="form-label">Email:</label>
                    <input type="email" id="newemail" name="newemail" class="input-text" placeholder="Email Address"
                        required>
                </div>
                <div class="label-td">
                    <label for="tele" class="form-label">Mobile Number:</label>
                    <input type="tel" id="tele" name="tele" class="input-text" placeholder="ex: 081234567890"
                        pattern="^08[0-9]{9,13}$">
                </div>
                <div class="label-td">
                    <label for="newpassword" class="form-label">Create New Password:</label>
                    <input type="password" id="newpassword" name="newpassword" class="input-text"
                        placeholder="New Password" required>
                </div>
                <div class="label-td">
                    <label for="cpassword" class="form-label">Confirm Password:</label>
                    <input type="password" id="cpassword" name="cpassword" class="input-text"
                        placeholder="Confirm Password" required>
                </div>
                <div>
                    <?php echo isset($error) ? $error : ''; ?>
                </div>
                <div>
                    <input type="submit" value="Sign Up" class="signup-btn btn-primary btn">
                </div>
            </div>
        </form>

        <div>
            <br>
            <label for="" class="sub-text">Already have an account?&#63; </label>
            <a href="login.php" class="hover-link1 non-style-link">Login</a>
            <br>
        </div>
    </div>
</body>

</html>
