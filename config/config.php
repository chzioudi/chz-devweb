<?php

$host = '31.11.39.236';      // Host del database Aruba
$user = 'Sql1880193';        // Nome utente MySQL
$password = '';  // Password del database
$db = '';        // Nome del database

$conn = new mysqli($host, $user, $password, $db);

if ($conn->connect_error) {
    die("Connessione fallita: " . $conn->connect_error);
} else {
    echo "<h6 style='color:green'>Connessione riuscita!</h6>";
}
?>
