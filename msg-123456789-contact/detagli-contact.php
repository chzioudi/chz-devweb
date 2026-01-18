<?php
 header('Content-Type: application/json');

 if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo json_encode(['error' => 'ID contatto non valido']);
    exit();
 }

 $id = intval($_GET['id']);

 $conn = new mysqli("localhost", "root", "", "sitochafik");
 if ($conn->connect_error) {
    echo json_encode(['error' => 'Errore di connessione al database']);
    exit();
 }
 $stmt = $conn->prepare("SELECT nome, cognome, tel, email, oggetto, msg FROM contact WHERE id = ?");
 if (!$stmt) {
    echo json_encode(['error' => 'Errore nella preparazione della query']);
    exit();
 }
 $stmt->bind_param("i", $id);
 $stmt->execute();
 $result = $stmt->get_result();

 if ($result->num_rows === 0) {
    echo json_encode(['error' => 'Contatto non trovato']);
 } else {
    $row = $result->fetch_assoc();
    echo json_encode($row);
 }
 $stmt->close();
 $conn->close();
