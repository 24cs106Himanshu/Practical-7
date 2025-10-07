<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style_dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        <h1>Dashboard</h1>
        <div class="user-info">
            <div class="user-welcome">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</div>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>
</body>
</html>