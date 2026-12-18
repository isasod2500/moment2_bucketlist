<?php
require_once __DIR__ . "/config.php";
?>

<form action="bucketlist.php" method="post" class="bucketlist-form">
    <div>
        <label for="name">Namn:</label>
        <input type="text" id="name" name="name" />
        <label for="description">Beskrivning:</label>
        <textarea name="description"></textarea>
        <label for="priority">Prioritet (1-5, viktigast till minst viktig):</label>
        <select name="priority">
            <option>1</option>
            <option>2</option>
            <option>3</option>
            <option>4</option>
            <option>5</option>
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