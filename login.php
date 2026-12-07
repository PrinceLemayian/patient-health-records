<?php
session_start();
require_once 'config/database.php';

$message = '';

if (isset($_GET['registered'])) {
    $message = 'Account created. You can now log in.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $findUser = $pdo->prepare(
        'SELECT id, full_name, email, password, role FROM users WHERE email = ?'
    );
    $findUser->execute([$email]);
    $user = $findUser->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['role'] = $user['role'];

        header('Location: dashboard.php');
        exit;
    }

    $message = 'Incorrect email address or password.';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | Patient Records</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h1>Patient Health Record System</h1>
    <h2>Staff Login</h2>

    <?php if ($message): ?>
        <p style="color: red;"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST">
        <p>
            <label>Email address</label><br>
            <input type="email" name="email" required>
        </p>

        <p>
            <label>Password</label><br>
            <input type="password" name="password" required>
        </p>

        <button type="submit">Log In</button>
    </form>

    <p>Need an account? <a href="register.php">Register here</a></p>
</body>
</html>
