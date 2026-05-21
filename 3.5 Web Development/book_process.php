<?php
require("connection.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $patient_name = $_POST['patient_name'] ?? '';
    $doctor_name  = $_POST['doctor_name']  ?? '';
    $date         = $_POST['date']         ?? '';
    $time         = $_POST['time']         ?? '';

    $patient_name = mysqli_real_escape_string($connection, $patient_name);
    $doctor_name  = mysqli_real_escape_string($connection, $doctor_name);
    $date         = mysqli_real_escape_string($connection, $date);
    $time         = mysqli_real_escape_string($connection, $time);

    $sql = "INSERT INTO appointment (doctor_name, patient_name, date, time)
            VALUES ('$doctor_name', '$patient_name', '$date', '$time')";

    if (mysqli_query($connection, $sql)) {
        echo "<p>Appointment booked successfully! <a href='index.php'>Go back to home page</a>.</p>";
    } else {
        echo "<p>Booking failed. Please try again later.</p>";
    }
} else {
    echo "<p>Please use the booking form to make an appointment.</p>";
}
?>