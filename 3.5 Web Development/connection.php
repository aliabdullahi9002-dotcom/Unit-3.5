<?php
$server = "localhost";
$username = "root";
$password = "";
$database = "dentist_clinic";

$connection = mysqli_connect($server, $username, $password, $database);

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}
?>