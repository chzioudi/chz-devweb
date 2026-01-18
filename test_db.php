<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include "config/config.php";

$result = $conn->query("SELECT * FROM contact LIMIT 1");
if (!$result) {
    die("Errore DB: " . $conn->error);
} else {
    echo "Query riuscita!";
}
