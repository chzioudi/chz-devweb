<?php
session_start();

// Per mostrare eventuali errori in fase di sviluppo
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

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
    $privacyAccettata = 1;

    // Validazione email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "❌ Inserisci un indirizzo email valido.";
        header("Location: index.php");
        exit();
    }

    // Connessione al database
    require_once "config/config.php";

    // Query con prepared statement
    $stmt = $conn->prepare(
        "INSERT INTO contact (nome, cognome, tel, oggetto, email, msg, privacy)
         VALUES (?, ?, ?, ?, ?, ?, ?)"
    );

    if ($stmt) {
        $stmt->bind_param("ssssssi", $nome, $cognome, $tel, $oggetto, $email, $msg, $privacyAccettata);

        if ($stmt->execute()) {
            $_SESSION['success'] = "✅ Il tuo messaggio è stato inviato con successo!";

            // ✅ Invia email di notifica
            $to = "info@chz-devweb.com";  // <-- tua email
            $subject = "📬 Nuovo messaggio dal sito";
            $message = "Hai ricevuto un nuovo messaggio dal sito:\n\n
Nome: $nome\n
Cognome: $cognome\n
Telefono: $tel\n
Email: $email\n
Oggetto: $oggetto\n
Messaggio:\n$msg
";
            $headers = "From: no-reply@chz-devweb.com\r\n" .
                       "Reply-To: $email\r\n" .
                       "Content-Type: text/plain; charset=UTF-8";

            // Prova a inviare l'email
            if (!mail($to, $subject, $message, $headers)) {
                $_SESSION['error'] = "❌ Messaggio salvato ma email non inviata.";
            }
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
