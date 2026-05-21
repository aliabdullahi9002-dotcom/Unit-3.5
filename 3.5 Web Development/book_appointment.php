<?php
require("connection.php");
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Book Appointment</title>
</head>
<body>

<nav>
    <a href="index.php">Home</a>
    <a href="registration.php">Register</a>
    <a href="book_appointment.php">Book Appointment</a>
    <a href="staff_login.php">Staff Area</a>
</nav>

<div class="container">
    <h1>Book an Appointment</h1>
    <form action="book_process.php" method="POST">
        <label>Patient Name</label>
        <input type="text" name="patient_name" required>

        <label>Choose Dentist</label>
        <select name="doctor_name" required>
            <option value="">-- Select Dentist --</option>
            <?php
            $result = mysqli_query($connection, "SELECT Name FROM doctors");
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<option value='" . $row['Name'] . "'>" . $row['Name'] . "</option>";
            }
            ?>
        </select>

        <label>Date</label>
        <input type="date" name="date" required>

        <label>Time</label>
        <input type="time" name="time" required>

        <input type="submit" value="Book Appointment">
    </form>
</div>

</body>
</html>