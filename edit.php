<?php
require_once __DIR__ . "/includes/config.php";
require_once __DIR__ . "/includes/classes/item.class.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    die("Ogiltigt ID.");
}

$item = new Item();
$data = $item->getItemById($id);

if (!$data) {
    die("Hittade inte posten.");
}

$name = $data['name'];
$description = $data['description'];
$priority = $data['priority'];
$type = $data['type'];

$formAction = "edit.php?id=" . $id;
$buttonText = "Spara ändringar";

$title = "Redigera bucketlist";
?>

<?php require_once __DIR__ . "/includes/mainmenu.php"; ?>

<main>
    <h1>Redigera bucketlist-post</h1>

    <?php if (isset($error)): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?php require_once __DIR__ . "/includes/form.php"; ?>
</main>