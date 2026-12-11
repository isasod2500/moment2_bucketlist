<?php
$title = "Startsida";
include("includes/mainmenu.php");

$db = new mysqli("localhost", "bucketlistdb", "bucketlist", "bucketlistdb") or die("Fel vid anslutning");

$sql = "SELECT * FROM items";

$result = mysqli_query($db, $sql) or die("Fel vid SQL fråga");

while ($row = mysqli_fetch_array($result)) {
    echo "<article><h3>" . $row['name'] . "</h3>";
    echo "<p>Beskrivning: " . $row['description'] . "</p>";
}

?>
<section>
    <h1>Välkommen</h1>
    <article>
            <p>Detta är startsidan </p>
    </article>
</section>
<?php include("includes/footer.php") ?>