<?php
session_start();
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $pass = $_POST['password'];
    $key  = $_POST['passkey'];

    // Hardcoded admin credentials (you can change)
    $admin_name = "willie";
    $admin_pass = "12345";
    $admin_key  = "SECRETKEY";

    if ($name === $admin_name && $pass === $admin_pass && $key === $admin_key) {
        $_SESSION['admin'] = true;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid credentials!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login - Mr Willie Proxy</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <h2>Admin Login</h2>
    <form method="post">
        <input type="text" name="name" placeholder="Admin Name" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <input type="text" name="passkey" placeholder="Passkey" required><br><br>
        <button type="submit">Login</button>
    </form>
    <p style="color:red;"><?php echo $error; ?></p>
</body>
</html>
