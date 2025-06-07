<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/animations.css">
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/login.css">
    <title>Login</title>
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
    $error = '';
    if ($_POST) {
        $email = $_POST['useremail'];
        $password = $_POST['userpassword'];
        $result = $database->query("select * from webuser where email='$email'");
        
        if ($result->num_rows == 1) {
            $utype = $result->fetch_assoc()['usertype'];
            
            if ($utype == 'p') {
                $checker = $database->query("select * from patient where pemail='$email' and ppassword='$password'");
                if ($checker->num_rows == 1) {
                    $_SESSION['user'] = $email;
                    $_SESSION['usertype'] = 'p';
                    header('location: patient/index.php');
                    exit();
                } else {
                    $error = 'Invalid email or password.';
                }
            } elseif ($utype == 'a') {
                $checker = $database->query("select * from admin where aemail='$email' and apassword='$password'");
                if ($checker->num_rows == 1) {
                    $_SESSION['user'] = $email;
                    $_SESSION['usertype'] = 'a';
                    header('location: admin/index.php');
                    exit();
                } else {
                    $error = 'Invalid email or password.';
                }
            } elseif ($utype == 'd') {
                $checker = $database->query("select * from doctor where docemail='$email' and docpassword='$password'");
                if ($checker->num_rows == 1) {
                    $_SESSION['user'] = $email;
                    $_SESSION['usertype'] = 'd';
                    header('location: doctor/index.php');
                    exit();
                } else {
                    $error = 'Invalid email or password.';
                }
            } elseif ($utype == 'ph') {
                $checker = $database->query("select * from pharmacist where paremail='$email' and parpassword='$password'");
                if ($checker->num_rows == 1) {
                    $_SESSION['user'] = $email;
                    $_SESSION['usertype'] = 'ph';
                    header('location: pharmacist/index.php');
                    exit();
                } else {
                    $error = 'Invalid email or password.';
                }
            } else {
                $error = 'Invalid email or password.';
            }
        } else {
            $error = 'Invalid email or password.';
        }
    }    
    ?>
    <div class="container <?php echo empty($error) ? 'fade-in' : ''; ?>">
        <p class="header-text">Welcome Back!</p>
        <p class="sub-text">Login with your details</p>

        <form action="" method="POST" class="<?php echo !empty($error) ? 'vibrate' : ''; ?>">
            <div class="form-body">
                <div class="label-td">
                    <label for="useremail" class="form-label">Email: </label>
                    <input type="email" id="useremail" name="useremail" class="input-text" placeholder="Email Address"
                        required>
                </div>
                <div class="label-td">
                    <label for="userpassword" class="form-label">Password: </label>
                    <input type="password" id="userpassword" name="userpassword" class="input-text"
                        placeholder="Password" required>
                </div>
                <div class ="sub-text">
                    <?php if (!empty($error))
                        echo "<p>$error</p>"; ?>
                </div>
                <div>
                    <input type="submit" value="Login" class="login-btn btn-primary btn">
                </div>
            </div>
        </form>

        <div>
            <br>
            <label for="" class="sub-text">Don't have an account&#63; </label>
            <a href="signup.php" class="hover-link1 non-style-link">Sign Up</a>
            <br>
        </div>
    </div>
</body>

</html>
