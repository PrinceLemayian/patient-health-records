<?php
require_once 'includes/auth.php';
require_once 'config/database.php';

$search = trim($_GET['search'] ?? '');

if ($search !== '') {
    $findPatients = $pdo->prepare(
        'SELECT * FROM patients
         WHERE patient_number LIKE ?
            OR first_name LIKE ?
            OR last_name LIKE ?
         ORDER BY last_name, first_name'
    );

    $searchTerm = '%' . $search . '%';
    $findPatients->execute([$searchTerm, $searchTerm, $searchTerm]);
} else {
    $findPatients = $pdo->query(
        'SELECT * FROM patients ORDER BY last_name, first_name'
    );
}

$patients = $findPatients->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pa
    <link rel="stylesheet" href="css/style.css">
ents | Patient Records</title>
</head>
<body>
    <h1>Patient List</h1>

    <p>
        <a href="dashboard.php">Dashboard</a> |
        <a href="patient_add.php">Register New Patient</a> |
        <a href="logout.php">Log Out</a>
    </p>

    <?php if (isset($_GET['added'])): ?>
        <p style="color: green;">Patient registered successfully.</p>
    <?php endif; ?>

    <form method="GET">
        <input
            type="search"
            name="search"
            placeholder="Search name or patient number"
            value="<?php echo htmlspecialchars($search); ?>"
        >
        <button type="submit">Search</button>

        <?php if ($search !== ''): ?>
            <a href="patients.php">Clear</a>
        <?php endif; ?>
    </form>

    <br>

    <?php if (count($patients) > 0): ?>
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>Patient Number</th>
                    <th>Name</th>
                    <th>Date of Birth</th>
                    <th>Gender</th>
                    <th>Phone</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($patients as $patient): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($patient['patient_number']); ?></td>
                        <td>
                            <?php
                            echo htmlspecialchars(
                                $patient['first_name'] . ' ' . $patient['last_name']
                            );
                            ?>
                        </td>
                        <td><?php echo htmlspecialchars($patient['date_of_birth']); ?></td>
                        <td><?php echo htmlspecialchars($patient['gender']); ?></td>
                        <td><?php echo htmlspecialchars($patient['phone'] ?? ''); ?></td>
                        <td>
                            <a href="patient_view.php?id=<?php echo $patient['id']; ?>">
                                View Record
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No patients found.</p>
    <?php endif; ?>
</body>
</html>
