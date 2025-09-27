<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['file'])) {
    $type = $_POST['type'];

    if ($type == "meme") {
        $targetDir = "../uploads/memes/";
        $allowed = ["jpg", "jpeg", "png", "gif"];
    } else {
        $targetDir = "../uploads/vpnfiles/";
        $allowed = ["zip", "ehi", "hc", "ovpn", "v2ray", "txt"];
    }

    $fileName = basename($_FILES["file"]["name"]);
    $targetFile = $targetDir . $fileName;
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if (in_array($fileExt, $allowed)) {
        if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFile)) {
            $message = "File uploaded successfully!";
        } else {
            $message = "Error uploading file.";
        }
    } else {
        $message = "Invalid file type.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Upload Files - Mr Willie Proxy</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <h2>Upload Files</h2>
    <form method="post" enctype="multipart/form-data">
        <label>Choose File:</label>
        <input type="file" name="file" required><br><br>

        <label>Upload as:</label>
        <select name="type">
            <option value="meme">Meme</option>
            <option value="vpn">VPN Config File</option>
        </select><br><br>

        <button type="submit">Upload</button>
    </form>
    <p style="color:green;"><?php echo $message; ?></p>

    <p><a href="dashboard.php">Back to Dashboard</a></p>
</body>
</html>
