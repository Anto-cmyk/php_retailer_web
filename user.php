<?php 
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
include "header.php";

if ($page == "home") {
    include "home.php";
} elseif ($page == "memes") {
    include "memes.php";
} elseif ($page == "premium") {
    include "premium.php";
} else {
    echo "<h2>404 - Page Not Found</h2>";
}

include "footer.php";
?>
