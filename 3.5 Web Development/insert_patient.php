<?php
require("connection.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = $_POST['name']    ?? '';
    $address = $_POST['address'] ?? '';
    $email   = $_POST['email']   ?? '';
    $number  = $_POST['number']  ?? '';
    $dob     = $_POST['age']     ?? '';

    $name    = mysqli_real_escape_string($connection, $name);
    $address = mysqli_real_escape_string($connection, $address);
    $email   = mysqli_real_escape_string($connection, $email);
    $number  = mysqli_real_escape_string($connection, $number);
    $dob     = mysqli_real_escape_string($connection, $dob);

    $sql = "INSERT INTO patients (name, address, email, number, dob)
            VALUES ('$name', '$address', '$email', '$number', '$dob')";

    if (mysqli_query($connection, $sql)) {
        echo "<p>Registration successful! <a href='index.php'>Go back to home page</a>.</p>";
    } else {
        echo "<p>Registration failed. Please try again later.</p>";
    }
} else {
    echo "<p>Please use the registration form to sign up.</p>";
}
?>