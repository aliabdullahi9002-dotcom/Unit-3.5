<?php
session_start();
// Immediately log in without checking password
$_SESSION['staff_logged_in'] = true;
header("Location: staff_area.php");
exit();
?>