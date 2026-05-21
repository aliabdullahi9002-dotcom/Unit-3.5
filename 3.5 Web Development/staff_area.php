<?php
session_start();
if (!isset($_SESSION['staff_logged_in'])) {
    header("Location: staff_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Staff Dashboard</title>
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
    <h1>Staff Dashboard</h1>
    <p>Welcome, staff member. Use the links to view reports.</p>
</div>

</body>
</html>