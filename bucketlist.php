<?php
$title = "Bucketlist";
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/mainmenu.php';

$db = new mysqli("localhost", "bucketlistdb", "bucketlist", "bucketlistdb") or die("Fel vid anslutning");

$sql = "SELECT * FROM items";

$result = mysqli_query($db, $sql) or die("Fel vid SQL fråga");

?>

<h1>Bucketlist</h1>
<h2>Skapa post</h2>

<?php include("includes/form.php"); ?>
<?php if ($result->num_rows > 0): ?>
    <?php while ($item = $result->fetch_assoc()): ?>
        <article class="bucketlistItem">
            <h4>Titel: <?= htmlspecialchars($item['name']) ?></h4>
            <p>Beskrivning: <?= htmlspecialchars($item['description']) ?></p>
            <p>Prioritet (1-5): <?= htmlspecialchars($item['priority']) ?></p>
            <p>Kategori: <?= htmlspecialchars($item['type']) ?></p>
        </article>
    <?php endwhile; ?>

<?php else: ?>
    <p>Det finns inga objekt i hinklistan ännu.</p>
<?php endif; ?>
<?php
include("includes/footer.php")
?>