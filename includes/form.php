<?php
require_once __DIR__ . "/config.php";

$name = $name ?? "";
$description = $description ?? "";
$priority = $priority ?? 1;
$type = $type ?? "Resor";
?>

<form action="<?= $formAction ?? 'bucketlist.php' ?>" method="post" class="bucketlist-form">
    <?php if (isset($id)): ?>
        <input type="hidden" name="id" value="<?= (int)$id ?>">
    <?php endif; ?>

    <div>
        <label for="name">Namn:</label>
        <input type="text" id="name" name="name"
            value="<?= htmlspecialchars($name ?? '', ENT_QUOTES, 'UTF-8') ?>" required>

        <label for="description">Beskrivning:</label>
        <textarea id="description" name="description" required><?= htmlspecialchars($description ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>

        <label for="priority">Prioritet (1-5, viktigast till minst viktig):</label>
        <select name="priority" id="priority">
            <?php for ($i = 1; $i <= 5; $i++): ?>
                <option value="<?= $i ?>" <?= (int)($priority ?? 1) === $i ? 'selected' : '' ?>>
                    <?= $i ?>
                </option>
            <?php endfor; ?>
        </select>

        <label for="type">Kategori:</label>
        <select name="type" id="type">
            <?php foreach (["Resor", "Språk", "Nöje", "Övrigt"] as $category): ?>
                <option value="<?= $category ?>" <?= ($type ?? 'Resor') === $category ? 'selected' : '' ?>>
                    <?= $category ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-actions">
        <button type="submit"><?= $buttonText ?? 'Spara' ?></button>
        <?php if (isset($id)): ?>
            <a href="bucketlist.php" class="cancelBtn">Avbryt</a>
        <?php endif; ?>
    </div>
</form>