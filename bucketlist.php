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
<?php
$item = new Item();

if (isset($_POST['delete'], $_POST['id'])) {
    $id = intval($_POST['id']);

    if ($item->deleteItem($id)) {
        echo "<p class='success'> Mål borttaget </p>";
    } else {
        echo "<p class='error'> Fel vid borttagning av mål </p>";
    }
}

if (isset($_POST["name"])) {
    $name = $_POST["name"];
    $desc = $_POST["description"];
    $prio = $_POST["priority"];
    $type = $_POST["type"];

    $errorlist = array();
    $success = true;

    if (!$item->setName($name)) {
        $success = false;
        array_push($errorlist, "Namnet får inte vara tomt eller kortare än fyra tecken.");
    }

    if (!$item->setDesc($desc)) {
        $success = false;
        array_push($errorlist, "Beskrivning får inte vara tom.");
    }

    if (!$item->setPrio($prio)) {
        $success = false;
        array_push($errorlist, "Prioritet från 1 till 5 måste anges");
    }

    if (!$item->setType($type)) {
        $success = false;
        array_push($errorlist, "Typ av mål måste anges. Om inget stämmer överens, välj 'Övrigt'");
    }


    if ($success) {
        if ($item->addItem($name, $desc, $prio, $type)) {
            echo "<p class='success'> Mål tillagt! </p>";
        } else {
            echo "<p class='error'> Fel påträffades </p>";
        }
    }

    if (count($errorlist) > 0) {
        foreach ($errorlist as $error) {
            echo "<p> $error </p>";
        }
    }
}
?>
<?php include("includes/form.php"); ?>
<h2>Mina mål</h2>
<?php if ($result->num_rows > 0): ?>
    <?php while ($item = $result->fetch_assoc()): ?>
        <article class="bucketlistItem">
            <h4 class="itemTitle">Titel: <?= htmlspecialchars($item['name']) ?></h4>
            <p class="itemDesc">Beskrivning: <?= htmlspecialchars($item['description']) ?></p>
            <p class="itemPrio">Prioritet (1-5): <?= htmlspecialchars($item['priority']) ?></p>
            <p class="itemCtgry">Kategori: <?= htmlspecialchars($item['type']) ?></p>
            <div class="item-actions">

                <a class="editBtn"
                    href="edit.php?id=<?= (int)$item['id'] ?>">
                    Redigera
                </a>

                <form action="bucketlist.php" method="post">
                    <input type="hidden" name="id"
                        value="<?= (int)$item['id'] ?>">

                    <button type="submit" name="delete" value="1"
                        class="deleteBtn">
                        Radera
                    </button>
                </form>

            </div>
        </article>
    <?php endwhile; ?>

<?php else: ?>
    <p>Det finns inga objekt i hinklistan ännu.</p>
<?php endif; ?>


<?php
include("includes/footer.php")
?>