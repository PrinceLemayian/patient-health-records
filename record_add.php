<?php
require_once 'includes/auth.php';
require_once 'config/database.php';

$patientId = filter_input(INPUT_GET, 'patient_id', FILTER_VALIDATE_INT);

if (!$patientId) {
    header('Location: patients.php');
    exit;
}

$getPatient = $pdo->prepare(
    'SELECT id, patient_number, first_name, last_name FROM patients WHERE id = ?'
);
$getPatient->execute([$patientId]);
$patient = $getPatient->fetch(PDO::FETCH_ASSOC);

if (!$patient) {
    header('Location: patients.php');
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $diagnosis = trim($_POST['diagnosis']);
    $notes = trim($_POST['notes']);
    $visitDate = $_POST['visit_date'];

    if (empty($diagnosis) || empty($visitDate)) {
        $message = 'Diagnosis and visit date are required.';
    } else {
        $addRecord = $pdo->prepare(
            'INSERT INTO medical_records
            (patient_id, diagnosis, notes, visit_date, created_by)
            VALUES (?, ?, ?, ?, ?)'
        );

        $addRecord->execute([
            $patientId,
            $diagnosis,
            $notes,
            $visitDate,
            $_SESSION['user_id']
        ]);

        header('Location: patient_view.php?id=' . $patientId . '&record_added=1');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Medical Record | Patient Records</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <p>
        <a href="dashboard.php">Dashboard</a> |
        <a href="patients.php">Patient List</a> |
        <a href="patient_view.php?id=<?php echo $patient['id']; ?>">Back to Patient</a> |
        <a href="logout.php">Log Out</a>
    </p>

    <h1>Add Medical Record</h1>

    <p>
        Patient:
        <strong>
            <?php
            echo htmlspecialchars(
                $patient['patient_number'] . ' — ' .
                $patient['first_name'] . ' ' . $patient['last_name']
            );
            ?>
        </strong>
    </p>

    <?php if ($message): ?>
        <p style="color: red;"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST">
        <p>
            <label>Visit Date *</label><br>
            <input
                type="date"
                name="visit_date"
                value="<?php echo date('Y-m-d'); ?>"
                max="<?php echo date('Y-m-d'); ?>"
                required
            >
        </p>

        <p>
            <label>Diagnosis *</label><br>
            <input type="text" name="diagnosis" maxlength="255" required>
        </p>

        <p>
            <label>Clinical Notes</label><br>
            <textarea name="notes" rows="8" cols="55"></textarea>
        </p>

        <button type="submit">Save Medical Record</button>
    </form>
</body>
</html>
