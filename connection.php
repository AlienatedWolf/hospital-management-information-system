<?php
$database = new mysqli("localhost", "root", "", "simrs");
if ($database->connect_error) {
    die("Connection failed:  " . $database->connect_error);
}
?>
