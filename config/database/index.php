
<?php
require 'config/db.php';
$stmt = $pdo->query(
    "SELECT * FROM jobs ORDER BY created_at DESC LIMIT 6"
);
$jobs = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Online Job Portal</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav>
    <h2>JobPortal</h2>
    <div>
        <a href="index.php">Home</a>
        <a href="jobs.php">Find Jobs</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout
