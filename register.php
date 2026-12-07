<?php
require_once 'config/database.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];
    $role = $_POST['role'];

    if (empty($fullName) || empty($email) || empty($password)) {
        $message = 'Please complete all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Enter a valid email address.';
    } elseif ($password !== $confirmPassword) {
        $message = 'Passwords do not match.';
    } elseif (strlen($password) < 8) {
        $message = 'Password must contain at least 8 characters.';
    } else {
        $checkUser = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $checkUser->execute([$email]);

        if ($checkUser->fetch()) {
            $message = 'An account with that email already exists.';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $addUser = $pdo->prepare(
                'INSERT INTO users (full_name, email, password, role)
                 VALUES (?, ?, ?, ?)'
            );

            $addUser->execute([$fullName, $email, $hashedPassword, $role]);

            header('Location: login.php?registered=1');
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Account | Patient Records</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h1>Create Staff Account</h1>

    <?php if ($message): ?>
        <p style="color: red;"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST">
        <p>
            <label>Full name</label><br>
            <input type="text" name="full_name" required>
        </p>

        <p>
            <label>Email address</label><br>
            <input type="email" name="email" required>
        </p>

        <p>
            <label>Role</label><br>
            <select name="role" required>
                <option value="receptionist">Receptionist</option>
                <option value="doctor">Doctor</option>
                <option value="admin">Administrator</option>
            </select>
        </p>

        <p>
            <label>Password</label><br>
            <input type="password" name="password" minlength="8" required>
        </p>

        <p>
            <label>Confirm password</label><br>
            <input type="password" name="confirm_password" minlength="8" required>
        </p>

        <button type="submit">Create Account</button>
    </form>

    <p>Already have an account? <a href="login.php">Log in</a></p>
</body>
</html>
