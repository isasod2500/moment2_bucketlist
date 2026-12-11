<?php 

include("includes/config.php");

$db = new mysqli(DBHOST, DBUSER, DBPASS, DBDATABASE);
if($db->connect_errno > 0) {
    die("Fel vid anstluning: " . $db->connect_error);
}

$sql = "DROP TABLE IF EXISTS items;";

$sql .= "
CREATE TABLE items(
        id INT(11) PRIMARY KEY AUTO_INCREMENT,
        name VARCHAR(25) NOT NULL,
        description TEXT NOT NULL,
        priority INT(1) NOT NULL,
        type VARCHAR(15) NOT NULL,
        created_at TIMESTAMP NOT NULL DEFAULT current_timestamp()
);
";

echo "<pre>$sql</pre>";

if($db->multi_query($sql)) {
    echo "Tabell skapad!"; 
} else {
    echo "Fel vid skapande av tabell";
}