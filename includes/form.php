<?php
require_once __DIR__ . "/config.php";
?>

<form action="index.php" method="post" class="bucketlist-form">
    <div>
        <label for="name">Namn:</label>
        <input type="text" id="name" name="name" />
        <label for="description">Beskrivning:</label>
        <textarea name="description"></textarea>
        <label for="priority">Prioritet:</label>
        <select name="priority">
            <option>1 (viktigast)</option>
            <option>2</option>
            <option>3</option>
            <option>4</option>
            <option>5 (minst viktig)</option>
        </select>
        <label for="type">Kategori:</label>
        <select name="type">
            <option>Resor</option>
            <option>Kunskap</option>
            <option>Nöje</option>
            <option>Övrigt</option>
        </select>
    </div>

    <button>Spara</button>
</form>