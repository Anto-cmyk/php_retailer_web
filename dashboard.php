<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Mr Willie Proxy</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <h2>Welcome, Admin</h2>
    <p><a href="upload.php">Upload Files</a> | <a href="logout.php">Logout</a></p>
</body>
</html>
