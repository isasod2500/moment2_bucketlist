<?php
$title = "Startsida";
include("includes/mainmenu.php");
require_once("includes/config.php");

$db = new mysqli(DBHOST, DBUSER, DBPASS, DBDATABASE);

if ($db->connect_errno) {
    die("Fel vid anslutning: " . $db->connect_error);
}


$sql = "SELECT * FROM items ORDER BY RAND() LIMIT 1";
$result = $db->query($sql);

$randomItem = $result->fetch_assoc();
?>

<h1>Hinklistan</h1>
<article>
    <h2>Eller bucketlist, som det också heter</h2>
    <section class="indexText">
        <p>
            Syftet bakom denna webbplats är att skapa en s.k Bucketlist, lagra dett i en SQL-databas med CRUD-möjligheter och sedan skriva ut databasen i html/php.
        </p>
    </section>
    <?php if ($randomItem): ?>
        <article id="exampleItem">
            <h3>Slumpvalt utdrag</h3>
            <h4>Titel: <?= htmlspecialchars($randomItem['name']) ?></h4>
            <p>Beskrivning: <?= htmlspecialchars($randomItem['description']) ?></p>
            <p>Prioritet (1-5): <?= htmlspecialchars($randomItem['priority']) ?></p>
            <p>Kategori: <?= htmlspecialchars($randomItem['type']) ?></p>
        </article>
    <?php else: ?>
        <p>Det finns inga objekt i hinklistan ännu.</p>
    <?php endif; ?>
    <section class="indexText">
        <p>Detta är första gången jag använt mig av PHP. Jag har sedan tidigare hört talats om det men aldrig egentligen förstått vad det är. Ironiskt nog fick man ju höra mycket om det bara häromveckan på grund av säkerhetsluckan som hittades.</p>
        <p>Jag var positivt överraskad när jag såg koden och hur lätt den egentligen verkar vara. Som vanligt är nyckelorden och syntaxen lite annorlunda såklart, men koncepten är fortfarande lika andra språk. </p>
    </section>
    <section class="indexText">
        <p>Det jag gillar främst men fortfarande måste vänja mig vid är komponent-byggandet. Jag har inte hittat en tydlig struktur än, jag velar mellan hur mycket jag ska dela upp komponenterna.</p>
        <p>Likt Data binding i Angular kan man lätt köra echo direkt i HTML-koden, istället för att manipulera innehållet i en separat .js fil med DOM.</p>
    </section>
    <section class="indexText">
        Nackdelar vet jag inte än, kanske att jag inte är proffs från början? Jag hittar nog problemen när jag blir mer van!
    </section>


</article>

<?php include("includes/footer.php") ?>