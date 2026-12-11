<?php
$title = "Bucketlist";
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/mainmenu.php';

$db = new mysqli("localhost", "bucketlistdb", "bucketlist", "bucketlistdb") or die("Fel vid anslutning");

$sql = "SELECT * FROM items";

$result = mysqli_query($db, $sql) or die("Fel vid SQL fråga");

while ($row = mysqli_fetch_array($result)) {
    echo "<article><h3>" . $row['name'] . "</h3>";
    echo "<p>Beskrivning: " . $row['description'] . "</p>";
}

?>

<h1>Kontakta oss</h1>
<p> Vi är från Sverige </p>

<?php include("includes/form.php"); ?>

<?php
include("includes/footer.php")
?>