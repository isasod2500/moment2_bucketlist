<?php
require_once __DIR__ . "/config.php";

$pages = array(
    "index.php" => "Start",
    "bucketlist.php" => "Bucketlist",
    "ai.php" => "AI",
);


?>
<!DOCTYPE html>
<html lang="sv">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <title><?= $sitename . $divider . $title ?> </title>
</head>
<header>
    <nav id="main-menu">
        <ul>
            <?php
            foreach ($pages as $url => $title) {
                $current = basename($_SERVER["SCRIPT_FILENAME"]);

                if ($url == $current) {
                    echo "<li class='current'><a href='$url'>$title</a></li>";
                } else {
                    echo "<li><a href='$url'>$title</a></li>";
                }
            }
            ?>
        </ul>
    </nav>
</header>
<main>

