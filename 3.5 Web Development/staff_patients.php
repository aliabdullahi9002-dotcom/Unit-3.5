<?php
session_start();
if (!isset($_SESSION['staff_logged_in'])) {
    header("Location: staff_login.php");
    exit();
}
require("connection.php");

$search = $_GET['search'] ?? '';
if ($search != '') {
    $search_escaped = mysqli_real_escape_string($connection, $search);
    $result = mysqli_query($connection, "SELECT * FROM patients WHERE name LIKE '%$search_escaped%'");
} else {
    $result = mysqli_query($connection, "SELECT * FROM patients");
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>All Patients</title>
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
    <h1>All Patients</h1>
    <form method="GET" action="staff_patients.php">
        <input type="text" name="search" placeholder="Search by name..." value="<?php echo htmlspecialchars($search); ?>">
        <input type="submit" value="Search">
    </form>
    <br>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID</th><th>Name</th><th>Address</th><th>Email</th><th>Phone</th><th>DOB</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['address']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['number']; ?></td>
            <td><?php echo $row['dob']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>