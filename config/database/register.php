<?php
require 'config/db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';

    if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL)
        || strlen($password) < 8
        || !in_array($role, ['jobseeker', 'employer'])) {
        $error = "Please enter valid details. Password must have at least 8 characters.";
    } else {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                "INSERT INTO users (name,email,password,role)
                 VALUES (?,?,?,?)"
            );
            $stmt->execute([$name, $email, $hash, $role]);

            header("Location: login.php");
            exit;
        } catch (PDOException $e) {
            $error = "Email already registered or registration failed.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - Job Portal</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <h2>Create Account</h2>

    <p class="error"><?= htmlspecialchars($error) ?></p>

    <form method="POST">
        <input type="text" name="name"
            placeholder="Full Name" required>

        <input type="email" name="email"
            placeholder="Email Address" required>

        <input type="password" name="password"
            placeholder="Password (minimum 8 characters)"
            minlength="8" required>

        <select name="role" required>
            <option value="">Select Account Type</option>
            <option value="jobseeker">Job Seeker</option>
            <option value="employer">Employer</option>
        </select>

        <button type="submit">Register</button>
    </form>

    <p>Already registered?
        <a href="login.php">Login</a>
    </p>
</div>
</body>
</html>
