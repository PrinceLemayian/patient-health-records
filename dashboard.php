<?php
require_once 'includes/auth.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | Patient Records</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h1>Dashboard</h1>

    <p>
        Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>.
        Your role is: <?php echo htmlspecialchars($_SESSION['role']); ?>.
    </p>

    <p>
    <a href="patient_add.php">Register New Patient</a> |
    <a href="patients.php">Manage Patients</a> |
    <a href="logout.php">Log Out</a>
    </p> 
</body>
</html>
