<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Patient Registration</title>
</head>
<body>

<nav>
    <a href="index.php">Home</a>
    <a href="registration.php">Register</a>
    <a href="book_appointment.php">Book Appointment</a>
    <a href="staff_login.php">Staff Area</a>
</nav>

<center>
    <h1>Patient Registration</h1>

    <form action="insert_patient.php" method="POST">
        <label>Full name</label><br>
        <input type="text" name="name" required placeholder="E.g Ali"><br><br>

        <label>Phone Number</label><br>
        <input type="number" name="number"><br><br>

        <label>Email</label><br>
        <input type="email" name="email"><br><br>

        <label>Address</label><br>
        <input type="text" name="address"><br><br>

        <label>Date of Birth</label><br>
        <input type="date" name="age"><br><br>

        <label>Gender</label>
        <select name="gender">
            <option>Male</option>
            <option>Female</option>
        </select><br><br>

        <input class="button" type="submit" value="Register">
    </form>

    <br>
    <a href="index.php">Back to homepage</a>
</center>

</body>
</html>