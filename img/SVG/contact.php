<?php
session_start();

// Controlla se la richiesta è POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Controlla accettazione della privacy
    if (!isset($_POST['privacy'])) {
        $_SESSION['error'] = "⚠️ Devi accettare la Privacy Policy per inviare il messaggio.";
        header("Location: index.php");
        exit();
    }

    // Prendi i dati dal form
    $nome = $_POST['nome'] ?? '';
    $cognome = $_POST['cognome'] ?? '';
    $tel = $_POST['tel'] ?? '';
    $email = $_POST['email'] ?? '';
    $oggetto = $_POST['oggetto'] ?? '';
    $msg = $_POST['msg'] ?? '';
    $privacyAccettata = 1; // Se siamo qui, è stata accettata

    // Validazione email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "❌ Inserisci un indirizzo email valido.";
        header("Location: index.php");
        exit();
    }
        require_once 'config/config.php';

    if ($conn->connect_error) {
        $_SESSION['error'] = "❌ Errore di connessione al database: " . $conn->connect_error;
        header("Location: access.php");
        exit();
    }

    // Query con prepared statement
    $stmt = $conn->prepare(
        "INSERT INTO contact (nome, cognome, tel, oggetto, email, msg, privacy)
         VALUES (?, ?, ?, ?, ?, ?, ?)"
    );

    if ($stmt) {
        $stmt->bind_param("ssssssi", $nome, $cognome, $tel, $oggetto, $email, $msg, $privacyAccettata);

        if ($stmt->execute()) {
            $_SESSION['success'] = "✅ Il tuo messaggio è stato inviato con successo!";
        } else {
            $_SESSION['error'] = "❌ Errore durante l'invio: " . $stmt->error;
        }

        $stmt->close();
    } else {
        $_SESSION['error'] = "❌ Errore nella preparazione della query.";
    }

    $conn->close();
    header("Location: index.php");
    exit();
}
?>
