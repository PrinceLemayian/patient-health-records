<?php
require_once 'includes/auth.php';
require_once 'config/database.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patientNumber = trim($_POST['patient_number']);
    $firstName = trim($_POST['first_name']);
    $lastName = trim($_POST['last_name']);
    $dateOfBirth = $_POST['date_of_birth'];
    $gender = $_POST['gender'];
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    if (
        empty($patientNumber) ||
        empty($firstName) ||
        empty($lastName) ||
        empty($dateOfBirth) ||
        empty($gender)
    ) {
        $message = 'Please complete all required fields.';
    } else {
        $checkPatient = $pdo->prepare(
            'SELECT id FROM patients WHERE patient_number = ?'
        );
        $checkPatient->execute([$patientNumber]);

        if ($checkPatient->fetch()) {
            $message = 'That patient number is already in use.';
        } else {
            $addPatient = $pdo->prepare(
                'INSERT INTO patients
                (patient_number, first_name, last_name, date_of_birth, gender, phone, address)
                VALUES (?, ?, ?, ?, ?, ?, ?)'
            );

            $addPatient->execute([
                $patientNumber,
                $firstName,
                $lastName,
                $dateOfBirth,
                $gender,
                $phone,
                $address
            ]);

            header('Location: patients.php?added=1');
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Patient | Patient Records</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h1>Register New Patient</h1>

    <p>
        <a href="dashboard.php">Dashboard</a> |
        <a href="patients.php">Patient List</a> |
        <a href="logout.php">Log Out</a>
    </p>

    <?php if ($message): ?>
        <p style="color: red;"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST">
        <p>
            <label>Patient Number *</label><br>
            <input type="text" name="patient_number" placeholder="e.g. P-0001" required>
        </p>

        <p>
            <label>First Name *</label><br>
            <input type="text" name="first_name" required>
        </p>

        <p>
            <label>Last Name *</label><br>
            <input type="text" name="last_name" required>
        </p>

        <p>
            <label>Date of Birth *</label><br>
            <input type="date" name="date_of_birth" max="<?php echo date('Y-m-d'); ?>" required>
        </p>

        <p>
            <label>Gender *</label><br>
            <select name="gender" required>
                <option value="">Select gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
            </select>
        </p>

        <p>
            <label>Phone Number</label><br>
            <input type="tel" name="phone">
        </p>

        <p>
            <label>Address</label><br>
            <textarea name="address" rows="4" cols="35"></textarea>
        </p>

        <button type="submit">Register Patient</button>
    </form>
</body>
</html>
