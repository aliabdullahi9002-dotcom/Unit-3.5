<?php
session_start();
if (!isset($_SESSION['staff_logged_in'])) {
    header("Location: staff_login.php");
    exit();
}
require("connection.php");
$result = mysqli_query($connection, "SELECT * FROM appointment WHERE date < CURDATE() ORDER BY date DESC, time DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Past Appointments</title>
</head>
<body>

<nav>
    <a href="staff_area.php">Dashboard</a>
    <a href="staff_patients.php">Patients</a>
    <a href="staff_future.php">Future</a>
    <a href="staff_past.php">Past</a>
    <a href="logout.php">Logout</a>
</nav>

<div class="container">
    <h1>Past Appointments</h1>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID</th><th>Doctor</th><th>Patient</th><th>Date</th><th>Time</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['doctor_name']; ?></td>
            <td><?php echo $row['patient_name']; ?></td>
            <td><?php echo $row['date']; ?></td>
            <td><?php echo $row['time']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>