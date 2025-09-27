<h2>Premium VPN Config Files</h2>
<p>Download the latest VPN config files below:</p>

<?php
$files = glob("uploads/vpnfiles/*.zip");
if ($files) {
    echo "<ul>";
    foreach ($files as $file) {
        $filename = basename($file);
        echo "<li><p>$filename</p>
        <button>Connect</button>
    
    
    </li>";
    }
    echo "</ul>";
} else {
    echo "<p>No premium files available yet.</p>";
}
?>
<style>
    li{
        width: 30%;
        height: 180px;
        border-radius: 12px;
        cursor: pointer;
        margin-left: 24px;
        background-color: brown;
    }
</style>

<a style='color:pink;cursor:pointer;align-self:center;justify-self:center;font-size:24;' href="bachup/mpesa.php">Pay Files</a>