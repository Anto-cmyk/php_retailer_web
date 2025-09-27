<h2>Memes Section</h2>
<p>Enjoy some funny VPN memes posted by the admin.</p>

<?php
$memes = glob("uploads/memes/*.{jpg,png,gif}", GLOB_BRACE);
if ($memes) {
    foreach ($memes as $meme) {
        echo "<div><img src='$meme' width='300' style='margin:10px;'></div>";
    }
} else {
    echo "<p>No memes uploaded yet.</p>";
}
?>
