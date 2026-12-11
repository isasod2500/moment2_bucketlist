<?php 
require_once __DIR__ . "/config.php";
?>

<form action="index.php" method="post">
    <div>
        <label for="color">Färg:</label>
        <select name="color">
            <option>Gul</option>
            <option>Blå</option>
            <option>Röd</option>
        </select>
    </div>

    <button>Submit</button>
</form>