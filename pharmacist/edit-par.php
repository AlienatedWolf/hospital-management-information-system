<?php
session_start();
if (isset($_SESSION["user"])) {
    if (($_SESSION["user"]) == "" or $_SESSION['usertype'] != 'ph') {
        header("location: ../login.php");
    }
} else {
    header("location: ../login.php");
}
include("../connection.php");
if ($_POST) {
    $result = $database->query("select * from webuser");
    $name = $_POST['name'];
    $oldemail = $_POST["oldemail"];
    $nic = $_POST['nic'];
    $email = $_POST['email'];
    $tele = $_POST['Tele'];
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];
    $id = $_POST['id00'];
    if ($password == $cpassword) {
        $error = '3';
        $result = $database->query("select pharmacist.parid from pharmacist inner join webuser on pharmacist.paremail=webuser.email where webuser.email='$email';");
        if ($result->num_rows == 1) {
            $id2 = $result->fetch_assoc()["parid"];
        } else {
            $id2 = $id;
        }
        echo $id2 . "jdfjdfdh";
        if ($id2 != $id) {
            $error = '1';
        } else {
            $sql1 = "update pharmacist set paremail='$email',parname='$name',parpassword='$password',parnic='$nic',partel='$tele' where parid=$id ;";
            $database->query($sql1);
            $sql1 = "update webuser set email='$email' where email='$oldemail' ;";
            $database->query($sql1);
            echo $sql1;
            $error = '4';
        }
    } else {
        $error = '2';
    }
} else {
    $error = '3';
}
header("location: settings.php?action=edit&error=" . $error . "&id=" . $id);
?>
</body>

</html>
