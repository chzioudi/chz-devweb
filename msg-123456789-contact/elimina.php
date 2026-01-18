<?php
if (!isset($_GET['id'])) exit("ID mancante");
$conn = new mysqli("localhost", "root", "", "sitochafik");
$id = intval($_GET['id']);
$conn->query("DELETE FROM contact WHERE id = $id");
echo "Contatto eliminato.";
