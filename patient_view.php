<?php
require_once 'includes/auth.php';
require_once 'config/database.php';

$patientId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$patientId) {
    header('Location: patients.php');
    exit;
}

$getPatient = $pdo->prepare('SELECT * FROM patients WHERE id = ?');
$getPatient->execute([$patientId]);
$patient = $getPatient->fetch(PDO::FETCH_ASSOC);

if (!$patient) {
    header('Location: patients.php');
    exit;
}

$getRecords = $pdo->prepare(
    'SELECT medical_records.*, users.full_name AS created_by_name
     FROM medical_records
     LEFT JOIN users ON medical_records.created_by = users.id
     WHERE medical_records.patient_id = ?
     ORDER BY medical_records.visit_date DESC, medical_records.id DESC'
);
$getRecords->execute([$patientId]);
$records = $getRecords->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>
        <?php echo htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']); ?>
        | Patient Record
    </title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <p>
        <a href="dashboard.php">Dashboard</a> |
        <a href="patients.php">Patient List</a> |
        <a href="patient_add.php">Register New Patient</a> |
        <a href="logout.php">Log Out</a>
    </p>

    <h1>
        <?php echo htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']); ?>
    </h1>

    <h2>Patient Details</h2>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Patient Number</th>
            <td><?php echo htmlspecialchars($patient['patient_number']); ?></td>
        </tr>
        <tr>
            <th>Date of Birth</th>
            <td><?php echo htmlspecialchars($patient['date_of_birth']); ?></td>
        </tr>
        <tr>
            <th>Gender</th>
            <td><?php echo htmlspecialchars($patient['gender']); ?></td>
        </tr>
        <tr>
            <th>Phone</th>
            <td><?php echo htmlspecialchars($patient['phone'] ?? ''); ?></td>
        </tr>
        <tr>
            <th>Address</th>
            <td><?php echo nl2br(htmlspecialchars($patient['address'] ?? '')); ?></td>
        </tr>
    </table>

    <h2>Medical Records</h2>

    <p>
        <a href="record_add.php?patient_id=<?php echo $patient['id']; ?>">
            Add Medical Record
        </a>
    </p>

    <?php if (isset($_GET['record_added'])): ?>
        <p style="color: green;">Medical record added successfully.</p>
    <?php endif; ?>

    <?php if (count($records) > 0): ?>
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>Visit Date</th>
                    <th>Diagnosis</th>
                    <th>Notes</th>
                    <th>Added By</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($records as $record): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($record['visit_date']); ?></td>
                        <td><?php echo htmlspecialchars($record['diagnosis']); ?></td>
                        <td><?php echo nl2br(htmlspecialchars($record['notes'] ?? '')); ?></td>
                        <td>
                            <?php
                            echo htmlspecialchars(
                                $record['created_by_name'] ?? 'Unknown user'
                            );
                            ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No medical records have been added for this patient.</p>
    <?php endif; ?>
</body>
</html>
